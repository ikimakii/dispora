<?php

namespace App\Http\Controllers\Youth;

use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Str;

/**
 * Kartu Identitas Pemuda Digital (E-Card PDF) untuk pemuda berstatus approved.
 */
class YouthCardController extends Controller
{
    public function download()
    {
        $user = auth()->user();
        $youth = $user->youth;

        if (!$youth) {
            return redirect()->route('dashboard')
                ->with('error', 'Profil pemuda belum ditemukan.');
        }

        if ($youth->submission_status !== 'approved') {
            return redirect()->route('dashboard')
                ->with('error', 'Kartu Pemuda Digital hanya tersedia setelah profil Anda disetujui (terverifikasi) oleh Dispora.');
        }

        $youth->load(['reportingVillage.district', 'identityVillage.district', 'educationLevel', 'achievements']);
        $printedAt = now();
        $cardNumber = sprintf('DISPORA-ME-%s-%05d', $youth->approved_at?->format('Y') ?? now()->format('Y'), $youth->id);
        $verifyHash = strtoupper(substr(hash('sha256', $cardNumber . '|' . $youth->id . '|' . config('app.key')), 0, 12));

        $pdf = Pdf::loadView('youth.ecard-pdf', [
            'youth'      => $youth,
            'cardNumber' => $cardNumber,
            'verifyHash' => $verifyHash,
            'printedAt'  => $printedAt,
        ])->setPaper('a5', 'landscape');

        $slug = Str::slug($youth->name ?: 'pemuda');
        return $pdf->download("kartu-pemuda-digital-{$slug}.pdf");
    }
}

