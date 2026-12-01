<?php

namespace App\Http\Controllers;

use App\Services\NikCheckService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * NikCheckController — FR-17: Fitur Cek NIK publik.
 *
 * Endpoint publik untuk memeriksa status NIK sebelum pendaftaran.
 * TIDAK ada data pribadi dalam response — hanya status generik (BR-03).
 */
class NikCheckController extends Controller
{
    public function __construct(
        private readonly NikCheckService $nikCheckService,
    ) {}

    /**
     * Tampilkan halaman Cek NIK publik.
     * GET /cek-nik
     */
    public function showPage(): View
    {
        return view('public.nik-check');
    }

    /**
     * Handle POST pengecekan NIK.
     * POST /api/v1/nik/check
     *
     * Validasi:
     *   - nik: wajib, 16 digit angka
     *   - birth_date: wajib, format Y-m-d
     *
     * Response JSON: { status, message, retryAfterSeconds }
     */
    public function check(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nik'        => ['required', 'digits:16'],
            'birth_date' => ['required', 'date_format:Y-m-d'],
        ], [
            'nik.required'        => 'NIK wajib diisi.',
            'nik.digits'          => 'NIK harus berupa 16 digit angka.',
            'birth_date.required' => 'Tanggal lahir wajib diisi.',
            'birth_date.date_format' => 'Format tanggal lahir tidak valid. Gunakan YYYY-MM-DD.',
        ]);

        $result = $this->nikCheckService->check(
            nik: $validated['nik'],
            birthDate: $validated['birth_date'],
            ipAddress: $request->ip(),
        );

        $httpStatus = $result['status'] === 'rate_limited' ? 429 : 200;

        return response()->json($result, $httpStatus);
    }

    /**
     * Tampilkan form klaim profil.
     * GET /klaim-profil
     */
    public function showClaimForm(Request $request): View
    {
        return view('public.claim-profile', [
            'prefillNik'       => $request->query('nik', ''),
            'prefillBirthDate' => $request->query('birth_date', ''),
        ]);
    }

    /**
     * Handle pengajuan klaim profil.
     * POST /api/v1/nik/claim
     *
     * Karena klaim memerlukan review manual Dispora, response hanya konfirmasi
     * bahwa tiket sudah diterima. Simpan klaim ke tabel claim_requests.
     */
    public function submitClaim(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nik'        => ['required', 'digits:16'],
            'birth_date' => ['required', 'date_format:Y-m-d'],
            'document'   => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'notes'      => ['nullable', 'string', 'max:1000'],
        ], [
            'nik.required'        => 'NIK wajib diisi.',
            'nik.digits'          => 'NIK harus berupa 16 digit angka.',
            'birth_date.required' => 'Tanggal lahir wajib diisi.',
            'birth_date.date_format' => 'Format tanggal lahir tidak valid.',
            'document.required'   => 'Dokumen identitas wajib diunggah.',
            'document.mimes'      => 'Dokumen harus berformat JPG, PNG, atau PDF.',
            'document.max'        => 'Ukuran dokumen maksimal 5 MB.',
        ]);

        $nikService = app(\App\Services\NikService::class);
        $fingerprint = $nikService->fingerprint($validated['nik']);
        $youth = \App\Models\Youth::where('nik_fingerprint', $fingerprint)->first();

        if (!$youth) {
            return response()->json([
                'status'  => 'not_found',
                'message' => 'Data NIK tidak ditemukan dalam sistem untuk diajukan klaim.',
            ], 404);
        }

        // Cek apakah sudah ada klaim pending
        $existingClaim = \App\Models\ClaimRequest::where('youth_id', $youth->id)
            ->where('status', 'pending')
            ->first();

        if ($existingClaim) {
            return response()->json([
                'status'  => 'conflict',
                'message' => 'Sudah ada tiket klaim yang sedang dalam proses peninjauan untuk profil ini.',
            ], 422);
        }

        // Simpan dokumen identitas ke private storage
        $uploadedFile = $request->file('document');
        $documentPath = $uploadedFile->store('claim-documents', 'private');
        $checksum = hash_file('sha256', $uploadedFile->getRealPath());

        $doc = \App\Models\Document::create([
            'owner_type'          => \App\Models\Youth::class,
            'owner_id'            => $youth->id,
            'storage_key'         => $documentPath,
            'original_name'       => $uploadedFile->getClientOriginalName(),
            'document_type'       => 'identity_claim',
            'mime_type'           => $uploadedFile->getMimeType(),
            'file_size_bytes'     => $uploadedFile->getSize(),
            'checksum'            => $checksum,
            'document_year'       => now()->year,
            'verification_status' => 'pending',
            'retention_status'    => 'active',
            'uploaded_by'         => auth()->id() ?? $youth->user_id,
        ]);

        // Buat tiket klaim — status pending untuk ditinjau Dispora (FR-17.5)
        \App\Models\ClaimRequest::create([
            'youth_id'     => $youth->id,
            'requested_by' => auth()->id(),
            'document_id'  => $doc->id,
            'notes'        => $validated['notes'] ?? null,
            'status'       => 'pending',
        ]);

        return response()->json([
            'status'  => 'submitted',
            'message' => 'Pengajuan klaim profil Anda telah diterima dan akan ditinjau oleh tim Dispora Muara Enim. Anda akan dihubungi melalui kantor Dispora.',
        ]);
    }
}
