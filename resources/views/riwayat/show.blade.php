@extends('layouts.kaba')
@section('title', 'Pesanan '.$o->nomor())

@php $F = \App\Support\Format::class; @endphp

@section('content')
<div class="wrap">
    <section class="blk stack" style="gap:18px;max-width:760px">
        <a href="{{ route('riwayat.index') }}" class="small">← Riwayat pesanan</a>
        <h1>Pesanan {{ $o->nomor() }}</h1>

        <div class="tbl"><table>
            <thead><tr><th>Menu</th><th class="r">Jumlah</th><th class="r">Harga</th><th class="r">Subtotal</th></tr></thead>
            <tbody>
            @foreach ($o->items as $i)
                <tr>
                    <td>{{ $i->product?->nama }}@if ($i->varian) <span class="muted small">({{ $i->varian }})</span>@endif</td>
                    <td class="r num">{{ $i->qty }}</td>
                    <td class="r num">{{ $F::rupiah($i->harga_satuan) }}</td>
                    <td class="r tnum">{{ $F::rupiah($i->qty * $i->harga_satuan) }}</td>
                </tr>
            @endforeach
            <tr><td colspan="3"><b>Total produk</b></td><td class="r tnum">{{ $F::rupiah($o->total_produk) }}</td></tr>
            </tbody>
        </table></div>

        <div class="card grid2">
            <div><div class="small muted">Metode</div><b>{{ $o->metodeLabel() }}</b></div>
            <div><div class="small muted">Tanggal {{ $o->metode_serah === 'ambil' ? 'ambil' : 'kirim' }}</div><b>{{ $F::tanggal($o->tanggal_serah, 'l, j F Y') }}</b></div>
            @if ($o->metode_serah === 'ambil')
                <div><div class="small muted">Event / lokasi</div>{{ $o->event?->nama }}<div class="small">{{ $o->event?->lokasi }} · {{ $o->event?->jamLabel() }}</div></div>
            @else
                <div><div class="small muted">Alamat</div>{{ $o->alamat_pengiriman }}</div>
                <div><div class="small muted">Catatan kurir</div>{{ $o->catatan_pengiriman ?: '-' }}</div>
            @endif
            <div><div class="small muted">Catatan pesanan</div>{{ $o->catatan ?: '-' }}</div>
        </div>

        <div class="note">
            @if ($o->metode_serah === 'ambil')
                Ambil pesanan di stand pada tanggal di atas dan bayar di stand.
            @else
                KABA akan menghubungi Anda lewat WhatsApp untuk ongkir dan pembayaran, lalu mengirim pesanan lewat ojek online.
            @endif
        </div>

        @php
            $pesanWa = "Halo KABA, saya ".auth()->user()->name.". Saya memesan {$o->nomor()} ({$o->ringkasanItem()}) untuk ".$F::tanggal($o->tanggal_serah, 'l, j F Y').'.';
        @endphp
        <div><a class="btn" href="{{ $F::waLink($profil->kontak_wa, $pesanWa) }}" target="_blank" rel="noopener">Kabari KABA via WhatsApp</a></div>
    </section>
</div>
@endsection
