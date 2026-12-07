@extends('layouts.kaba')
@section('title', 'Riwayat Pesanan')

@section('content')
<div class="wrap">
    <section class="blk stack" style="gap:18px">
        <div class="head" style="margin:0">
            <div>
                <h1>Riwayat pesanan saya</h1>
                <p class="muted small" style="margin-top:6px">Halaman ini berisi riwayat saja; pelacakan status pesanan belum termasuk ruang lingkup.</p>
            </div>
            <a class="btn" href="{{ \App\Support\Format::waLink($profil->kontak_wa, 'Halo KABA, saya mau tanya pesanan saya.') }}" target="_blank" rel="noopener">Tanya via WhatsApp</a>
        </div>

        @if ($pesanan->isEmpty())
            <div class="card empty">Belum ada pesanan. <a href="{{ route('menu.index') }}">Mulai pesan</a></div>
        @else
            <div class="tbl"><table>
                <thead><tr><th>No.</th><th>Tanggal</th><th>Metode</th><th>Lokasi / alamat</th><th>Menu</th><th class="r">Total produk</th><th></th></tr></thead>
                <tbody>
                @foreach ($pesanan as $o)
                    <tr>
                        <td class="tnum">{{ $o->nomor() }}@if ($o->subscription_id)<div><span class="chip">Langganan</span></div>@endif</td>
                        <td class="num" style="white-space:nowrap">{{ \App\Support\Format::tanggal($o->tanggal_serah) }}</td>
                        <td>{{ $o->metode_serah === 'ambil' ? 'Ambil' : 'Kirim' }}</td>
                        <td>{{ $o->lokasiLabel() }}</td>
                        <td class="small">{{ $o->ringkasanItem() }}</td>
                        <td class="r tnum">{{ \App\Support\Format::rupiah($o->total_produk) }}</td>
                        <td><a class="btn sm" href="{{ route('riwayat.show', $o) }}">Detail</a></td>
                    </tr>
                @endforeach
                </tbody>
            </table></div>
        @endif
    </section>
</div>
@endsection
