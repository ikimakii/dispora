<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Document;
use App\Models\Organization;
use App\Models\Youth;
use App\Services\ScopeResolver;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Controller pratinjau dokumen privat berotorisasi (§12.3, FR-14).
 */
class DocumentController extends Controller
{
    public function __construct(
        private ScopeResolver $scopeResolver,
    ) {}

    public function preview(Document $document): StreamedResponse
    {
        $user = auth()->user();
        $subject = $document->owner;
        $authorized = false;

        if ($subject instanceof Youth) {
            if ($user->user_type === 'pemuda' && $subject->user_id === $user->id) {
                $authorized = true;
            } elseif (
                in_array($user->user_type, ['operator_desa', 'operator_kecamatan', 'verifikator_dispora', 'admin_dispora'], true)
                && $user->account_status === 'active'
                && $this->scopeResolver->canAccessYouth($user, $subject)
            ) {
                $authorized = true;
            }
        } elseif ($subject instanceof Organization) {
            if (in_array($user->user_type, ['admin_dispora', 'verifikator_dispora'], true) && $user->account_status === 'active') {
                $authorized = true;
            } elseif ($user->user_type === 'admin_okp' && $user->organization_id === $subject->id) {
                $authorized = true;
            }
        } elseif (in_array($user->user_type, ['admin_dispora', 'verifikator_dispora'], true) && $user->account_status === 'active') {
            $authorized = true;
        }

        if (!$authorized) {
            AuditLog::record('access_document_denied', $user->id, $document->owner_type, $document->owner_id, [
                'actor_role' => $user->user_type,
            ]);
            abort(403, 'Anda tidak memiliki izin untuk melihat dokumen ini.');
        }

        AuditLog::record('access_document', $user->id, $document->owner_type, $document->owner_id, [
            'actor_role' => $user->user_type,
        ]);

        if (!Storage::disk('private')->exists($document->storage_key)) {
            abort(404, 'Berkas dokumen tidak ditemukan di penyimpanan privat.');
        }

        $ext = pathinfo($document->original_name ?? 'file', PATHINFO_EXTENSION) ?: 'bin';

        return Storage::disk('private')->response($document->storage_key, "dokumen-{$document->id}.{$ext}", [
            'Content-Type'        => $document->mime_type ?: 'application/octet-stream',
            'Content-Disposition' => "inline; filename=\"dokumen-{$document->id}.{$ext}\"",
            'Cache-Control'       => 'no-store, no-cache, private',
        ]);
    }
}

