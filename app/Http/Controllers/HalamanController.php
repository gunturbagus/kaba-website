<?php

namespace App\Http\Controllers;

use App\Models\BusinessGallery;
use App\Models\BusinessHistory;
use App\Models\BusinessProfile;
use App\Models\Event;
use App\Models\Feedback;
use App\Models\Product;

class HalamanController extends Controller
{
    public function beranda()
    {
        $feedbacks = Feedback::with(['user', 'product'])->where('is_visible', true)->latest()->get();

        return view('beranda', [
            'profil' => BusinessProfile::utama(),
            'sejarah' => BusinessHistory::orderBy('urutan')->get(),
            'fotoUtama' => BusinessGallery::orderBy('urutan')->first(),
            'produk' => Product::aktif()->with('photos')->limit(4)->get(),
            'slot' => Event::slotAmbil(1)->first(),
            'feedbacks' => $feedbacks->take(3),
            'ratingRata' => $feedbacks->avg('rating'),
            'jumlahUlasan' => $feedbacks->count(),
        ]);
    }

    public function tentang()
    {
        return view('tentang', [
            'profil' => BusinessProfile::utama(),
            'sejarah' => BusinessHistory::orderBy('urutan')->get(),
            'galeri' => BusinessGallery::orderBy('urutan')->get(),
        ]);
    }

    public function jadwal()
    {
        $semua = Event::all();

        return view('jadwal', [
            'rutin' => $semua->where('is_rutin', true),
            'mendatang' => $semua->where('is_rutin', false)->filter(fn ($e) => $e->tanggal?->gte(today()))->sortBy('tanggal'),
            'lewat' => $semua->where('is_rutin', false)->filter(fn ($e) => $e->tanggal?->lt(today()))->sortByDesc('tanggal'),
        ]);
    }
}
