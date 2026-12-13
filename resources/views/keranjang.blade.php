@extends('layouts.kaba')
@section('title', 'Keranjang')

@push('head')
<link rel="stylesheet" href="{{ \App\Support\Aset::url('css/keranjang.css') }}">
@endpush

@php
    $F = \App\Support\Format::class;
    $metode = old('metode_serah', 'ambil');
    // Jika datang dari halaman Jadwal ("Pesan untuk jadwal ini"), pilih tanggal terdekat event itu
    $slotTerpilih = old('slot');
    if (! $slotTerpilih && $pilihEvent) {
        $cocok = $slot->first(fn ($s) => (string) $s['event']->id === (string) $pilihEvent);
        $slotTerpilih = $cocok ? $cocok['event']->id.'|'.$cocok['tanggal']->toDateString() : null;
    }
@endphp

@section('content')
<div class="wrap kr-halaman">
    <h1>Keranjang dan checkout</h1>

    @if ($baris->isEmpty())
        <div class="kr-kosong">
            <h2>Keranjangmu masih kosong</h2>
            <p class="muted">Pilih menu yang kamu mau, lalu kembali ke sini untuk membuat pesanan.</p>
            <a class="btn pri lg" href="{{ route('menu.index') }}">Lihat menu</a>
        </div>
    @else
        <div class="kr-tata">
            <div class="kr-kiri">
                <section aria-labelledby="judul-pesanan">
                    <h2 id="judul-pesanan">Pesananmu</h2>
                    <ul class="kr-isi">
                        @foreach ($baris as $b)
                            <li class="kr-baris" style="--i:{{ $loop->index }}">
                                <a class="im" href="{{ route('menu.show', $b['produk']) }}" tabindex="-1" aria-hidden="true">@if ($b['produk']->fotoUtamaUrl())<img src="{{ $b['produk']->fotoUtamaUrl() }}" alt="">@endif</a>
                                <div class="nama">
                                    <a href="{{ route('menu.show', $b['produk']) }}"><strong>{{ $b['produk']->nama }}</strong></a>
                                    @if ($b['varian'])<span class="kecil muted">Rasa: {{ $b['varian'] }}</span>@endif
                                    <span class="kecil muted">{{ $F::rupiah($b['produk']->harga) }} per porsi</span>
                                </div>
                                <div class="qty">
                                    <form method="POST" action="{{ route('keranjang.ubah', $b['kunci']) }}">@csrf @method('PATCH')<input type="hidden" name="aksi" value="kurang"><button type="submit" aria-label="Kurangi {{ $b['produk']->nama }}">−</button></form>
                                    <span aria-label="Jumlah">{{ $b['qty'] }}</span>
                                    <form method="POST" action="{{ route('keranjang.ubah', $b['kunci']) }}">@csrf @method('PATCH')<input type="hidden" name="aksi" value="tambah"><button type="submit" aria-label="Tambah {{ $b['produk']->nama }}">+</button></form>
                                </div>
                                <strong class="sub">{{ $F::rupiah($b['subtotal']) }}</strong>
                                <form class="hapus" method="POST" action="{{ route('keranjang.hapus', $b['kunci']) }}">@csrf @method('DELETE')<button class="btn sm ghost danger" type="submit" aria-label="Hapus {{ $b['produk']->nama }} dari keranjang">Hapus</button></form>
                            </li>
                        @endforeach
                    </ul>
                    <a class="btn" href="{{ route('menu.index') }}">Tambah menu lain</a>
                </section>

                <form id="form-checkout" class="kr-form stack" method="POST" action="{{ route('checkout') }}" data-metode="{{ $metode }}">
                    @csrf
                    <h2>Cara menerima pesanan</h2>
                    <div class="seg">
                        <label><input type="radio" name="metode_serah" value="ambil" @checked($metode === 'ambil')>Ambil di stand</label>
                        <label><input type="radio" name="metode_serah" value="kirim" @checked($metode === 'kirim')>Dikirim</label>
                    </div>

                    <div class="only-ambil stack">
                        <label class="f">Pilih tanggal dan lokasi ambil
                            <select name="slot" id="slot">
                                @foreach ($slot as $s)
                                    @php $nilai = $s['event']->id.'|'.$s['tanggal']->toDateString(); @endphp
                                    <option value="{{ $nilai }}" @selected($slotTerpilih === $nilai)>
                                        {{ $F::tanggal($s['tanggal']) }}, {{ $s['event']->nama }} ({{ $s['event']->jamLabel() }})
                                    </option>
                                @endforeach
                            </select>
                        </label>
                    </div>

                    <div class="only-kirim stack">
                        @if ($tidakBisaKirim->isNotEmpty())
                            <div class="note err">Menu berikut hanya bisa diambil di stand: <b>{{ $tidakBisaKirim->implode(', ') }}</b>. Hapus dari keranjang atau pilih ambil di stand.</div>
                        @endif
                        <label class="f">Alamat lengkap<textarea name="alamat_pengiriman" id="alamat_pengiriman" placeholder="Jalan, nomor rumah, kelurahan, kecamatan">{{ old('alamat_pengiriman') }}</textarea></label>
                        <div class="grid2">
                            <label class="f">Tanggal kirim<input type="date" name="tanggal_kirim" id="tanggal_kirim" min="{{ today()->addDay()->toDateString() }}" value="{{ old('tanggal_kirim', today()->addDay()->toDateString()) }}"></label>
                            <label class="f">Catatan untuk kurir<input name="catatan_pengiriman" id="catatan_pengiriman" value="{{ old('catatan_pengiriman') }}" placeholder="Patokan atau titik antar"></label>
                        </div>
                    </div>

                    <label class="f">Catatan pesanan (boleh dikosongkan)<input name="catatan" id="catatan" value="{{ old('catatan') }}" placeholder="Contoh: es teh kurang manis"></label>
                </form>
            </div>

            <aside class="kr-ringkasan" aria-labelledby="judul-ringkasan">
                <h2 id="judul-ringkasan">Ringkasan</h2>
                <dl>
                    <div><dt>Jumlah porsi</dt><dd>{{ $baris->sum('qty') }}</dd></div>
                    <div class="total"><dt>Total produk</dt><dd><span class="harga besar">{{ $F::rupiah($total) }}</span></dd></div>
                </dl>
                <p class="bayar bayar-ambil">Bayar di stand saat mengambil pesanan.</p>
                <p class="bayar bayar-kirim">Belum termasuk ongkir. Ongkir dan pembayaran dikonfirmasi lewat WhatsApp ke {{ auth()->user()->no_wa }}. Pengiriman dilakukan sendiri oleh KABA lewat ojek online.</p>
                <button class="btn pri lg blok" type="submit" form="form-checkout">Buat pesanan</button>
                <p class="kecil muted pemesan">Pemesan: {{ auth()->user()->name }}, {{ auth()->user()->no_wa }}</p>
            </aside>
        </div>
    @endif
</div>
@endsection
