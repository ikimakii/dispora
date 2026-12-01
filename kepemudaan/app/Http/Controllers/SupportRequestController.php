<?php

namespace App\Http\Controllers;

use App\Models\AccountAction;
use App\Models\AuditLog;
use App\Models\SupportRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class SupportRequestController extends Controller
{
    // =========================================================================
    // FITUR PUBLIK (Pusat Bantuan Akun — FR-17, AT-19)
    // =========================================================================

    /**
     * Tampilkan formulir publik permintaan bantuan akun.
     */
    public function create()
    {
        return view('public.support.create');
    }

    /**
     * Simpan permohonan bantuan akun publik (tanpa login).
     * DILARANG meminta NIK atau unggah dokumen di formulir publik (FR-17).
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'issue_type' => ['required', Rule::in(array_keys(SupportRequest::ISSUE_TYPES))],
            'applicant_name' => 'required|string|max:150',
            'region_or_organization' => 'nullable|string|max:200',
            'contact_channel' => 'required|in:email,phone',
            'contact_value' => 'required|string|max:150',
            'description' => 'required|string|max:1000',
        ], [
            'applicant_name.required' => 'Nama lengkap pemohon wajib diisi.',
            'contact_value.required' => 'Kontak yang dapat dihubungi (Email atau WhatsApp/HP) wajib diisi.',
            'description.required' => 'Penjelasan kendala akun wajib diisi.',
        ]);

        $ticket = SupportRequest::create([
            'issue_type' => $validated['issue_type'],
            'applicant_name' => $validated['applicant_name'],
            'region_or_organization' => $validated['region_or_organization'] ?? null,
            'contact_channel' => $validated['contact_channel'],
            'contact_value' => $validated['contact_value'],
            'description' => $validated['description'],
            'status' => SupportRequest::STATUS_BARU,
        ]);

        // Coba tautkan secara otomatis jika kontak sama dengan user terdaftar (tanpa mengekspos ke publik)
        $potentialUser = User::where('email', $validated['contact_value'])
            ->orWhere('phone', $validated['contact_value'])
            ->first();
        if ($potentialUser) {
            $ticket->update(['related_user_id' => $potentialUser->id]);
        }

        return redirect()->route('support.success', ['code' => $ticket->ticket_code])
            ->with('ticket_code', $ticket->ticket_code)
            ->with('contact_channel', $validated['contact_channel']);
    }

    /**
     * Tampilkan halaman konfirmasi sukses pengiriman tiket bantuan.
     */
    public function success(Request $request)
    {
        $code = $request->query('code', session('ticket_code'));
        if (!$code) {
            return redirect()->route('support.create');
        }

        return view('public.support.success', compact('code'));
    }

    /**
     * Tampilkan halaman formulir cek status tiket publik.
     */
    public function statusForm()
    {
        return view('public.support.status');
    }

    /**
     * Proses pengecekan status tiket (Kode Tiket + Kontak Pemohon) (FR-17, AT-19).
     */
    public function checkStatus(Request $request)
    {
        $validated = $request->validate([
            'ticket_code' => 'required|string|max:50',
            'contact_value' => 'required|string|max:150',
        ], [
            'ticket_code.required' => 'Kode tiket bantuan wajib diisi.',
            'contact_value.required' => 'Kontak pemohon (Email / No. HP) wajib diisi untuk verifikasi.',
        ]);

        $fingerprint = SupportRequest::generateContactFingerprint($validated['contact_value']);

        $ticket = SupportRequest::where('ticket_code', strtoupper(trim($validated['ticket_code'])))
            ->where('contact_fingerprint', $fingerprint)
            ->first();

        if (!$ticket) {
            return back()->withInput()->withErrors([
                'not_found' => 'Tiket tidak ditemukan atau kontak yang dimasukkan tidak cocok. Pastikan kode tiket dan kontak sama persis dengan yang diisikan saat pengajuan.',
            ]);
        }

        return view('public.support.status', compact('ticket'));
    }

    // =========================================================================
    // FITUR ADMINISTRATOR DISPORA (Kotak Masuk Bantuan Akun — FR-17, AT-20)
    // =========================================================================

    /**
     * Daftar tiket bantuan akun di panel Dispora.
     */
    public function index(Request $request)
    {
        $query = SupportRequest::with(['assignedUser', 'identityVerifiedBy', 'relatedUser']);

        if ($request->filled('status') && array_key_exists($request->status, SupportRequest::STATUSES)) {
            $query->where('status', $request->status);
        }

        if ($request->filled('issue') && array_key_exists($request->issue, SupportRequest::ISSUE_TYPES)) {
            $query->where('issue_type', $request->issue);
        }

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('ticket_code', 'like', "%{$search}%")
                  ->orWhere('applicant_name', 'like', "%{$search}%")
                  ->orWhere('region_or_organization', 'like', "%{$search}%");
            });
        }

        $tickets = $query->latest('id')->paginate(15)->withQueryString();

        $counts = [
            'all' => SupportRequest::count(),
            'baru' => SupportRequest::where('status', SupportRequest::STATUS_BARU)->count(),
            'sedang_diproses' => SupportRequest::where('status', SupportRequest::STATUS_SEDANG_DIPROSES)->count(),
            'menunggu_verifikasi' => SupportRequest::where('status', SupportRequest::STATUS_MENUNGGU_VERIFIKASI)->count(),
            'selesai' => SupportRequest::where('status', SupportRequest::STATUS_SELESAI)->count(),
            'ditolak' => SupportRequest::where('status', SupportRequest::STATUS_DITOLAK)->count(),
        ];

        return view('dispora.support.index', compact('tickets', 'counts'));
    }

    /**
     * Tampilkan detail tiket bantuan akun beserta panel aksi dan verifikasi.
     */
    public function show(SupportRequest $supportRequest)
    {
        $supportRequest->load(['assignedUser', 'identityVerifiedBy', 'relatedUser.district', 'relatedUser.village']);

        // Cari potensi akun jika belum tertaut
        $potentialUsers = [];
        if (!$supportRequest->related_user_id) {
            $potentialUsers = User::where('name', 'like', "%{$supportRequest->applicant_name}%")
                ->orWhere('email', $supportRequest->contact_value)
                ->orWhere('phone', $supportRequest->contact_value)
                ->limit(5)
                ->get();
        }

        return view('dispora.support.show', compact('supportRequest', 'potentialUsers'));
    }

    /**
     * Perbarui status alur penanganan tiket bantuan (FR-17, AT-20).
     */
    public function updateStatus(Request $request, SupportRequest $supportRequest)
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(array_keys(SupportRequest::STATUSES))],
            'internal_notes' => 'nullable|string|max:1000',
        ]);

        $oldStatus = $supportRequest->status;
        $supportRequest->status = $validated['status'];
        $supportRequest->assigned_to = Auth::id();

        if ($request->filled('internal_notes')) {
            $timestamp = now()->translatedFormat('d M Y H:i');
            $newNote = "[{$timestamp} oleh " . Auth::user()->name . "]: " . $validated['internal_notes'];
            $supportRequest->internal_notes = $supportRequest->internal_notes
                ? $supportRequest->internal_notes . "\n\n" . $newNote
                : $newNote;
        }

        if (in_array($validated['status'], [SupportRequest::STATUS_SELESAI, SupportRequest::STATUS_DITOLAK])) {
            $supportRequest->resolved_at = now();
        }

        $supportRequest->save();

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'support_status_change',
            'subject_type' => SupportRequest::class,
            'subject_id' => $supportRequest->id,
            'ip_address' => $request->ip(),
            'user_agent' => substr($request->userAgent() ?? '', 0, 500),
            'context' => [
                'ticket_code' => $supportRequest->ticket_code,
                'old_status' => $oldStatus,
                'new_status' => $supportRequest->status,
            ],
            'logged_at' => now(),
        ]);

        return back()->with('success', "Status tiket {$supportRequest->ticket_code} berhasil diubah menjadi: " . SupportRequest::STATUSES[$supportRequest->status]);
    }

    /**
     * Rekam verifikasi identitas pemohon (Wajib sebelum aksi sensitif — AT-20, D9).
     */
    public function verifyIdentity(Request $request, SupportRequest $supportRequest)
    {
        $validated = $request->validate([
            'verification_method' => 'required|string|max:150',
            'notes' => 'required|string|max:500',
        ], [
            'verification_method.required' => 'Metode verifikasi identitas pemohon wajib dipilih.',
            'notes.required' => 'Catatan verifikasi identitas wajib diisi.',
        ]);

        $supportRequest->identity_verified_by = Auth::id();
        $supportRequest->identity_verified_at = now();
        $supportRequest->verification_method = $validated['verification_method'];

        // Jika status tiket sebelumnya menunggu verifikasi, alihkan otomatis ke sedang diproses
        if ($supportRequest->status === SupportRequest::STATUS_MENUNGGU_VERIFIKASI || $supportRequest->status === SupportRequest::STATUS_BARU) {
            $supportRequest->status = SupportRequest::STATUS_SEDANG_DIPROSES;
        }

        $timestamp = now()->translatedFormat('d M Y H:i');
        $verifyNote = "[{$timestamp} IDENTITAS TERVERIFIKASI oleh " . Auth::user()->name . "]: Metode: {$validated['verification_method']}. Catatan: {$validated['notes']}";
        $supportRequest->internal_notes = $supportRequest->internal_notes
            ? $supportRequest->internal_notes . "\n\n" . $verifyNote
            : $verifyNote;

        $supportRequest->save();

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'support_identity_verified',
            'subject_type' => SupportRequest::class,
            'subject_id' => $supportRequest->id,
            'ip_address' => $request->ip(),
            'user_agent' => substr($request->userAgent() ?? '', 0, 500),
            'context' => [
                'ticket_code' => $supportRequest->ticket_code,
                'method' => $validated['verification_method'],
            ],
            'logged_at' => now(),
        ]);

        return back()->with('success', "Identitas pemohon tiket {$supportRequest->ticket_code} telah berhasil diverifikasi.");
    }

    /**
     * Tutup tiket bantuan dengan keterangan resolusi publik (FR-17).
     */
    public function resolve(Request $request, SupportRequest $supportRequest)
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in([SupportRequest::STATUS_SELESAI, SupportRequest::STATUS_DITOLAK])],
            'resolution_notes' => 'required|string|max:1000',
        ], [
            'resolution_notes.required' => 'Keterangan penyelesaian atau penolakan wajib diisi untuk pemohon.',
        ]);

        $supportRequest->status = $validated['status'];
        $supportRequest->resolution_notes = $validated['resolution_notes'];
        $supportRequest->resolved_at = now();
        $supportRequest->assigned_to = Auth::id();
        $supportRequest->save();

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'support_ticket_resolved',
            'subject_type' => SupportRequest::class,
            'subject_id' => $supportRequest->id,
            'ip_address' => $request->ip(),
            'user_agent' => substr($request->userAgent() ?? '', 0, 500),
            'context' => [
                'ticket_code' => $supportRequest->ticket_code,
                'final_status' => $supportRequest->status,
                'resolution_notes' => $supportRequest->resolution_notes,
            ],
            'logged_at' => now(),
        ]);

        return back()->with('success', "Tiket {$supportRequest->ticket_code} berhasil ditutup dengan status " . SupportRequest::STATUSES[$supportRequest->status]);
    }

    /**
     * Tampilkan kontak pemohon tiket tidak tersamar dengan otorisasi khusus dan audit (AT-17, AT-20).
     */
    public function revealContact(Request $request, SupportRequest $supportRequest)
    {
        $validated = $request->validate([
            'reason' => 'required|string|max:255',
        ], [
            'reason.required' => 'Alasan pembukaan kontak tiket wajib diisi untuk pencatatan audit.',
        ]);

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'support_reveal_contact',
            'subject_type' => SupportRequest::class,
            'subject_id' => $supportRequest->id,
            'ip_address' => $request->ip(),
            'user_agent' => substr($request->userAgent() ?? '', 0, 500),
            'context' => [
                'ticket_code' => $supportRequest->ticket_code,
                'reason' => $validated['reason'],
            ],
            'logged_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'ticket_code' => $supportRequest->ticket_code,
            'applicant_name' => $supportRequest->applicant_name,
            'contact_channel' => $supportRequest->contact_channel,
            'contact_value' => $supportRequest->contact_value,
        ]);
    }

    /**
     * Eksekusi tindakan akun cepat terkait tiket bantuan (Reset Password atau Ubah Kontak).
     * AT-20: HANYA BOLEH DIJALANKAN JIKA IDENTITAS PEMOHON TELAH DIVERIFIKASI!
     */
    public function quickAction(Request $request, SupportRequest $supportRequest)
    {
        $validated = $request->validate([
            'action_type' => 'required|in:reset_access,update_contact',
            'user_id' => 'required|exists:users,id',
            'new_contact' => 'nullable|string|max:150',
            'reason' => 'required|string|max:255',
        ], [
            'reason.required' => 'Alasan tindakan wajib diisi untuk pencatatan audit.',
        ]);

        // AT-20: Verifikasi identitas pemohon WAJIB sebelum tindakan dilakukan!
        if (empty($supportRequest->identity_verified_at)) {
            return back()->withErrors([
                'action_denied' => 'Tindakan ditolak! Identitas pemohon wajib tercatat terverifikasi sebelum melakukan perubahan kontak atau reset akses akun (AT-20).',
            ]);
        }

        $targetUser = User::findOrFail($validated['user_id']);

        if ($validated['action_type'] === 'reset_access') {
            $tempPassword = Str::password(10, true, true, false, false);
            $targetUser->update([
                'password' => Hash::make($tempPassword),
                'password_reset_required' => true,
            ]);

            AccountAction::record([
                'user_id' => $targetUser->id,
                'action' => 'reset_access',
                'performed_by' => Auth::id(),
                'support_request_id' => $supportRequest->id,
                'reason' => $validated['reason'] . " (Berdasarkan tiket {$supportRequest->ticket_code})",
            ]);

            $supportRequest->update([
                'related_user_id' => $targetUser->id,
                'status' => SupportRequest::STATUS_SELESAI,
                'resolution_notes' => "Akses akun telah direset oleh administrator. Kata sandi sementara telah diterbitkan: {$tempPassword} (Pengguna wajib mengganti kata sandi saat masuk).",
                'resolved_at' => now(),
            ]);

            return back()->with('success', "Akses akun {$targetUser->username} berhasil direset. Kata sandi sementara: {$tempPassword}. Tiket telah ditandai Selesai.");
        } elseif ($validated['action_type'] === 'update_contact') {
            if (empty($validated['new_contact'])) {
                return back()->withErrors(['new_contact' => 'Kontak baru wajib diisi untuk pembaruan kontak.']);
            }

            $oldContact = [
                'email' => $targetUser->masked_email,
                'phone' => $targetUser->masked_phone,
            ];

            if (filter_var($validated['new_contact'], FILTER_VALIDATE_EMAIL)) {
                $targetUser->update(['email' => $validated['new_contact']]);
            } else {
                $targetUser->update(['phone' => $validated['new_contact']]);
            }

            $newContact = [
                'email' => $targetUser->masked_email,
                'phone' => $targetUser->masked_phone,
            ];

            AccountAction::record([
                'user_id' => $targetUser->id,
                'action' => 'update_contact',
                'performed_by' => Auth::id(),
                'support_request_id' => $supportRequest->id,
                'old_values' => $oldContact,
                'new_values' => $newContact,
                'reason' => $validated['reason'] . " (Berdasarkan tiket {$supportRequest->ticket_code})",
            ]);

            $supportRequest->update([
                'related_user_id' => $targetUser->id,
                'status' => SupportRequest::STATUS_SELESAI,
                'resolution_notes' => "Kontak akun pengguna berhasil diperbarui sesuai permohonan yang telah diverifikasi.",
                'resolved_at' => now(),
            ]);

            return back()->with('success', "Kontak akun {$targetUser->username} berhasil diperbarui. Tiket telah ditandai Selesai.");
        }

        return back();
    }
}

