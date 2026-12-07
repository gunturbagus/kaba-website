<?php

namespace App\Http\Controllers;

use App\Models\BusinessProfile;
use App\Models\Order;
use Illuminate\Http\Request;

/** Riwayat pesanan pelanggan. Pelacakan status tidak termasuk ruang lingkup. */
class RiwayatController extends Controller
{
    public function index(Request $request)
    {
        return view('riwayat.index', [
            'pesanan' => $request->user()->orders()->with(['event', 'items.product'])->orderByDesc('tanggal_serah')->orderByDesc('id')->get(),
            'profil' => BusinessProfile::utama(),
        ]);
    }

    public function show(Request $request, Order $order)
    {
        abort_unless((int) $order->user_id === (int) $request->user()->id, 404);
        $order->load(['event', 'items.product']);

        return view('riwayat.show', ['o' => $order, 'profil' => BusinessProfile::utama()]);
    }
}
