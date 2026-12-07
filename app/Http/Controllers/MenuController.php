<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->query('filter', 'semua');
        $q = trim((string) $request->query('q', ''));

        $produk = Product::aktif()->with('photos')
            ->when(in_array($filter, ['rumahan', 'kerjasama']), fn ($b) => $b->where('jenis', $filter))
            ->when($filter === 'kirim', fn ($b) => $b->where('is_dikirim', true))
            ->when($q !== '', fn ($b) => $b->where(fn ($w) => $w->whereLike('nama', "%{$q}%")
                ->orWhereLike('deskripsi', "%{$q}%")
                ->orWhereLike('kategori', "%{$q}%")))
            ->orderBy('id')
            ->get();

        return view('menu.index', compact('produk', 'filter', 'q'));
    }

    public function show(Product $product)
    {
        abort_unless($product->is_active, 404);
        $product->load('photos');

        return view('menu.show', [
            'p' => $product,
            'ulasan' => $product->feedbacks()->with('user')->where('is_visible', true)->latest()->get(),
        ]);
    }
}
