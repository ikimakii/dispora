<?php

namespace App\Services;

use App\Models\Document;
use App\Models\AuditLog;
use App\Models\User;
use App\Models\Youth;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * DocumentService — upload dan akses dokumen identitas secara aman (§12.3).
 *
 * ATURAN:
 * - Whitelist JPEG/PNG/PDF
 * - Nama file ACAK (tidak mengekspos identitas pemilik)
 * - Akses via endpoint berotorisasi; file TIDAK bisa diakses dengan URL langsung (§12.3)
 * - Setiap akses dokumen identitas DICATAT di audit log (FR-14)
 * - File tidak pernah di-serve dari public storage
 */
class DocumentService
{
    private ScopeResolver $scopeResolver;
    private const ALLOWED_MIMES = ['image/jpeg', 'image/png', 'application/pdf'];
    private const MAX_SIZE_BYTES = 3 * 1024 * 1024; // 3 MB (§12.3)

    public function __construct(ScopeResolver $scopeResolver)
    {
        $this->scopeResolver = $scopeResolver;
    }

    /**
     * Upload dokumen ke private storage dengan nama acak.
     */
    public function upload(
        UploadedFile $file,
        string $ownerType,
        int $ownerId,
        string $documentType,
        User $uploader,
        ?int $documentYear = null
    ): Document {
        // Validasi MIME type (verifikasi MIME nyata, bukan ekstensi) (§12.3)
        $mimeType = $file->getMimeType();
        if (!in_array($mimeType, self::ALLOWED_MIMES)) {
            throw new \InvalidArgumentException(
                'Format berkas tidak didukung. Gunakan JPEG, PNG, atau PDF.'
            );
        }

        // Validasi ukuran
        if ($file->getSize() > self::MAX_SIZE_BYTES) {
            throw new \InvalidArgumentException(
                'Berkas lebih dari 3 MB. Kompres berkas dan coba lagi.'
            );
        }

        // Validasi Magic Bytes, Skrip PDF aktif, dan Sanitasi EXIF gambar (§12.3, AT-17)
        $sanitizedPath = $this->validateAndSanitizeFile($file);

        // Simpan dengan nama acak (§12.3 — mencegah path traversal dan eksposur identitas)
        $ext = $file->extension() ?: 'bin';
        $randomName = Str::uuid() . '.' . $ext;
        $targetDirectory = 'documents/' . date('Y/m');
        $targetPath = $targetDirectory . '/' . $randomName;

        Storage::disk('private')->put(
            $targetPath,
            file_get_contents($sanitizedPath)
        );

        // Bersihkan file temporary sanitasi jika ada
        if ($sanitizedPath !== $file->getRealPath() && file_exists($sanitizedPath)) {
            @unlink($sanitizedPath);
        }

        // Hitung checksum dari berkas tersimpan
        $checksum = hash('sha256', Storage::disk('private')->get($targetPath));

        $document = Document::create([
            'owner_type'      => $ownerType,
            'owner_id'        => $ownerId,
            'storage_key'     => $targetPath,
            'original_name'   => $file->getClientOriginalName(),
            'document_type'   => $documentType,
            'mime_type'       => $mimeType,
            'file_size_bytes' => Storage::disk('private')->size($targetPath),
            'checksum'        => $checksum,
            'document_year'   => $documentYear ?? now()->year,
            'verification_status' => 'pending',
            'retention_status'=> 'active',
            'uploaded_by'     => $uploader->id,
        ]);

        AuditLog::record('upload_document', $uploader->id, $ownerType, $ownerId, [
            'document_id'   => $document->id,
            'document_type' => $documentType,
            // TIDAK menyimpan nama file asli atau storage_key di log (FR-14)
        ]);

        return $document;
    }

    /**
     * Verifikasi magic bytes, tolak skrip aktif PDF, dan strip metadata EXIF (§12.3, AT-17).
     *
     * @return string Path absolut ke berkas siap simpan (asli atau sanitized temporary)
     */
    private function validateAndSanitizeFile(UploadedFile $file): string
    {
        $realPath = $file->getRealPath();
        $handle = fopen($realPath, 'rb');
        if (!$handle) {
            throw new \InvalidArgumentException('Gagal membaca berkas yang diunggah.');
        }

        $header = fread($handle, 12);
        fclose($handle);

        $isJpeg = str_starts_with($header, "\xFF\xD8\xFF");
        $isPng  = str_starts_with($header, "\x89\x50\x4E\x47\x0D\x0A\x1A\x0A");
        $isPdf  = str_starts_with($header, "%PDF-");

        if (!$isJpeg && !$isPng && !$isPdf) {
            throw new \InvalidArgumentException(
                'Format berkas tidak valid berdasarkan pemeriksaan magic bytes (§12.3).'
            );
        }

        // Jika PDF, tolak JavaScript / skrip aktif / embedded actions berbahaya
        if ($isPdf) {
            $content = file_get_contents($realPath);
            if (preg_match('/(\/JavaScript|\/JS\b|\/Launch\b|\/EmbeddedFiles\b)/i', $content)) {
                throw new \InvalidArgumentException(
                    'Dokumen PDF mengandung skrip aktif atau lampiran yang dilarang (§12.3).'
                );
            }
            return $realPath;
        }

        // Jika JPEG atau PNG, re-encode menggunakan GD untuk menghilangkan metadata EXIF & GPS
        if (extension_loaded('gd')) {
            $tempSanitized = tempnam(sys_get_temp_dir(), 'sanitized_img_');
            if ($isJpeg) {
                $img = @imagecreatefromjpeg($realPath);
                if ($img !== false) {
                    imagejpeg($img, $tempSanitized, 90);
                    imagedestroy($img);
                    return $tempSanitized;
                }
            } elseif ($isPng) {
                $img = @imagecreatefrompng($realPath);
                if ($img !== false) {
                    imagepng($img, $tempSanitized, 8);
                    imagedestroy($img);
                    return $tempSanitized;
                }
            }
        }

        return $realPath;
    }

    /**
     * Stream dokumen ke response (berotorisasi).
     * Setiap akses dokumen identitas dicatat (FR-14, AT-10).
     */
    public function streamDocument(Document $document, User $accessor): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        // Cek kewenangan akses
        $subject = $document->owner;
        if ($subject instanceof Youth) {
            if (!$this->scopeResolver->canAccessIdentityDocument($accessor, $subject)) {
                // Catat percobaan akses yang ditolak
                AuditLog::record('access_document_denied', $accessor->id, get_class($subject), $subject->id, [
                    'document_id' => $document->id,
                ]);
                abort(403, 'Anda tidak memiliki akses ke dokumen ini.');
            }
        }

        // Catat akses yang diizinkan (FR-14)
        AuditLog::record('access_document', $accessor->id, $document->owner_type, $document->owner_id, [
            'document_id'   => $document->id,
            'document_type' => $document->document_type,
        ]);

        if (!Storage::disk('private')->exists($document->storage_key)) {
            abort(404, 'Dokumen tidak ditemukan.');
        }

        return Storage::disk('private')->response($document->storage_key, $document->original_name, [
            'Content-Type'        => $document->mime_type,
            'Content-Disposition' => 'inline; filename="dokumen.' . pathinfo($document->original_name, PATHINFO_EXTENSION) . '"',
            'Cache-Control'       => 'no-store, no-cache, private',
        ]);
    }
}
