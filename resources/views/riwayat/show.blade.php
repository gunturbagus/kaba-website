@extends('layouts.kaba')
@section('title', 'Pesanan '.$o->nomor())

@push('head')
<link rel="stylesheet" href="{{ \App\Support\Aset::url('css/riwayat.css') }}">
@endpush

@php
    $F = \App\Support\Format::class;
    $ambil = $o->metode_serah === 'ambil';
    $pesanWa = "Halo KABA, saya ".auth()->user()->name.". Saya memesan {$o->nomor()} ({$o->ringkasanItem()}) untuk ".$F::tanggal($o->tanggal_serah, 'l, j F Y').'.';
@endphp

@section('content')
<div class="wrap rw-halaman rw-detail">
    <nav class="rw-remah" aria-label="Posisi halaman"><a href="{{ route('riwayat.index') }}">Riwayat pesanan</a><span aria-hidden="true">/</span><span>{{ $o->nomor() }}</span></nav>
    <h1>Pesanan {{ $o->nomor() }}</h1>

    <section class="rw-jadwal" aria-label="Jadwal serah terima">
        <span class="label">{{ $ambil ? 'Ambil di stand pada' : 'Dikirim pada' }}</span>
        <strong>{{ $F::tanggal($o->tanggal_serah, 'l, j F Y') }}</strong>
        @if ($ambil)
            <span>{{ $o->event?->nama }}@if ($o->event), {{ $o->event->jamLabel() }}@endif</span>
            <span>{{ $o->event?->lokasi }}</span>
        @else
            <span>{{ $o->alamat_pengiriman }}</span>
        @endif
        <p>{{ $ambil ? 'Bayar di stand saat mengambil pesanan.' : 'KABA akan menghubungi kamu lewat WhatsApp untuk ongkir dan pembayaran, lalu mengirim pesanan lewat ojek online.' }}</p>
        <a class="btn putih lg" href="{{ $F::waLink($profil->kontak_wa, $pesanWa) }}" target="_blank" rel="noopener">Kabari KABA via WhatsApp</a>
    </section>

    <section class="rw-rincian" aria-labelledby="judul-rincian">
        <h2 id="judul-rincian">Rincian pesanan</h2>
        <ul>
            @foreach ($o->items as $i)
                <li>
                    <span class="im">@if ($i->product?->fotoUtamaUrl())<img src="{{ $i->product->fotoUtamaUrl() }}" alt="">@endif</span>
                    <span class="nama">
                        <strong>{{ $i->product?->nama }}</strong>
                        @if ($i->varian)<span class="kecil muted">Rasa: {{ $i->varian }}</span>@endif
                        <span class="kecil muted">{{ $i->qty }} × {{ $F::rupiah($i->harga_satuan) }}</span>
                    </span>
                    <strong class="sub">{{ $F::rupiah($i->qty * $i->harga_satuan) }}</strong>
                </li>
            @endforeach
        </ul>
        <div class="total"><span>Total produk</span><span class="harga besar">{{ $F::rupiah($o->total_produk) }}</span></div>
        @unless ($ambil)<p class="kecil muted">Belum termasuk ongkir.</p>@endunless
    </section>

    @if ($o->catatan || (! $ambil && $o->catatan_pengiriman))
        <dl class="rw-catatan">
            @if ($o->catatan)<div><dt>Catatan pesanan</dt><dd>{{ $o->catatan }}</dd></div>@endif
            @if (! $ambil && $o->catatan_pengiriman)<div><dt>Catatan untuk kurir</dt><dd>{{ $o->catatan_pengiriman }}</dd></div>@endif
        </dl>
    @endif
</div>
@endsection
