<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Youth;
use App\Models\Organization;
use Illuminate\Http\Request;

/**
 * Halaman publik (PUBLIC role).
 * - Beranda ringan, pengumuman, panduan, login, daftar
 * - TIDAK ada direktori pribadi, pencarian NIK, atau statistik individu (§5.1)
 * - TIDAK ada angka cakupan populasi (§8.1 DESIGN)
 */
class HomeController extends Controller
{
    public function index()
    {
        $announcements = Announcement::active()->orderBy('publish_at', 'desc')->get();

        return view('home', [
            'announcements' => $announcements,
            'bannerAnnouncement' => $announcements->where('show_as_banner', true)->first(),
            'modalAnnouncement'  => $announcements->where('show_as_modal', true)->first(),
        ]);
    }

    public function guide()
    {
        return view('public.guide');
    }

    public function announcements()
    {
        $announcements = Announcement::active()
            ->orderBy('publish_at', 'desc')
            ->paginate(10);

        return view('public.announcements', compact('announcements'));
    }
}
