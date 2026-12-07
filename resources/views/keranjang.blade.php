@extends('layouts.kaba')
@section('title', 'Keranjang')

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
<div class="wrap">
    <section class="blk stack" style="gap:20px">
        <h1>Keranjang &amp; Checkout</h1>

        @if ($baris->isEmpty())
            <div class="card empty">Keranjang masih kosong. <a href="{{ route('menu.index') }}">Pilih menu</a></div>
        @else
            <div class="tbl"><table>
                <thead><tr><th>Menu</th><th class="r">Harga</th><th>Jumlah</th><th class="r">Subtotal</th><th></th></tr></thead>
                <tbody>
                @foreach ($baris as $b)
                    <tr>
                        <td><b>{{ $b['produk']->nama }}</b>@if ($b['varian'])<div class="small muted">Rasa: {{ $b['varian'] }}</div>@endif</td>
                        <td class="r num">{{ $F::rupiah($b['produk']->harga) }}</td>
                        <td>
                            <div class="qty">
                                <form method="POST" action="{{ route('keranjang.ubah', $b['kunci']) }}">@csrf @method('PATCH')<input type="hidden" name="aksi" value="kurang"><button type="submit" aria-label="Kurangi">−</button></form>
                                <span>{{ $b['qty'] }}</span>
                                <form method="POST" action="{{ route('keranjang.ubah', $b['kunci']) }}">@csrf @method('PATCH')<input type="hidden" name="aksi" value="tambah"><button type="submit" aria-label="Tambah">+</button></form>
                            </div>
                        </td>
                        <td class="r tnum">{{ $F::rupiah($b['subtotal']) }}</td>
                        <td><form method="POST" action="{{ route('keranjang.hapus', $b['kunci']) }}">@csrf @method('DELETE')<button class="btn sm ghost danger" type="submit">Hapus</button></form></td>
                    </tr>
                @endforeach
                <tr>
                    <td colspan="3"><b>Total produk</b><div class="small muted">Belum termasuk ongkir jika dikirim</div></td>
                    <td class="r"><span class="price" style="font-size:22px">{{ $F::rupiah($total) }}</span></td>
                    <td></td>
                </tr>
                </tbody>
            </table></div>

            <form class="card stack" method="POST" action="{{ route('checkout') }}" data-metode="{{ $metode }}">
                @csrf
                <h2>Cara menerima pesanan</h2>
                <div class="seg">
                    <label><input type="radio" name="metode_serah" value="ambil" @checked($metode === 'ambil')>Ambil di stand</label>
                    <label><input type="radio" name="metode_serah" value="kirim" @checked($metode === 'kirim')>Dikirim</label>
                </div>

                <div class="only-ambil stack">
                    <label class="f">Event, lokasi &amp; tanggal ambil
                        <select name="slot" id="slot">
                            @foreach ($slot as $s)
                                @php $nilai = $s['event']->id.'|'.$s['tanggal']->toDateString(); @endphp
                                <option value="{{ $nilai }}" @selected($slotTerpilih === $nilai)>
                                    {{ $F::tanggal($s['tanggal']) }} · {{ $s['event']->nama }} ({{ $s['event']->jamLabel() }})
                                </option>
                            @endforeach
                        </select>
                    </label>
                    <div class="small muted">Pembayaran dilakukan di stand saat mengambil pesanan.</div>
                </div>

                <div class="only-kirim stack">
                    @if ($tidakBisaKirim->isNotEmpty())
                        <div class="note err">Menu berikut hanya bisa diambil di stand: <b>{{ $tidakBisaKirim->implode(', ') }}</b>. Hapus dari keranjang atau pilih ambil di stand.</div>
                    @endif
                    <label class="f">Alamat lengkap<textarea name="alamat_pengiriman" id="alamat_pengiriman" placeholder="Jalan, nomor rumah, kelurahan, kecamatan">{{ old('alamat_pengiriman') }}</textarea></label>
                    <div class="grid2">
                        <label class="f">Tanggal kirim<input type="date" name="tanggal_kirim" id="tanggal_kirim" min="{{ today()->addDay()->toDateString() }}" value="{{ old('tanggal_kirim', today()->addDay()->toDateString()) }}"></label>
                        <label class="f">Catatan untuk kurir<input name="catatan_pengiriman" id="catatan_pengiriman" value="{{ old('catatan_pengiriman') }}" placeholder="Patokan / titik antar"></label>
                    </div>
                    <div class="note small">Pengiriman dilakukan sendiri oleh KABA lewat ojek online. Ongkir dan pembayaran dikonfirmasi lewat WhatsApp ke {{ auth()->user()->no_wa }}.</div>
                </div>

                <label class="f">Catatan pesanan (opsional)<input name="catatan" id="catatan" value="{{ old('catatan') }}" placeholder="Contoh: es teh kurang manis"></label>
                <div class="row between">
                    <span class="muted small">Pemesan: {{ auth()->user()->name }} · {{ auth()->user()->no_wa }}</span>
                    <button class="btn pri" type="submit">Buat pesanan</button>
                </div>
            </form>
        @endif
    </section>
</div>
@endsection
