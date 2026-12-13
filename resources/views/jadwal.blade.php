@extends('layouts.kaba')
@section('title', 'Jadwal & Lokasi')

@push('head')
<link rel="stylesheet" href="{{ \App\Support\Aset::url('css/jadwal.css') }}">
@endpush

@php
    $F = \App\Support\Format::class;
    $peta = fn ($lokasi) => 'https://www.google.com/maps/search/?api=1&query='.rawurlencode($lokasi);
@endphp

@section('content')
<div class="wrap jd-halaman">
    <div class="jd-kepala">
        <h1>Temui kami di sini</h1>
        <p class="muted">Lokasi stand bisa berubah mengikuti event. Pesan dulu dari website, lalu pilih tanggal dan lokasi ambil saat checkout.</p>
    </div>

    @foreach ($rutin as $e)
        @php $tanggal = $e->tanggalBerikutnya(4); @endphp
        <section class="jd-rutin" aria-labelledby="rutin-{{ $e->id }}">
            <div class="jd-rutin-teks">
                <h2 id="rutin-{{ $e->id }}">Setiap {{ $F::HARI_LABEL[$e->hari_rutin] ?? '' }}, {{ $e->jamLabel() }}</h2>
                <p class="lokasi">{{ $e->lokasi }}</p>
                @if ($e->keterangan)<p class="ket">{{ $e->keterangan }}</p>@endif
                <div class="jd-tombol">
                    <a class="btn putih lg" href="{{ route('keranjang.index', ['event' => $e->id]) }}">Pesan untuk jadwal ini</a>
                    <a class="btn garis lg" href="{{ $peta($e->lokasi) }}" target="_blank" rel="noopener">Buka di Google Maps</a>
                </div>
            </div>
            <div class="jd-tanggal">
                <span class="judul">Tanggal berikutnya</span>
                <ol>
                    @foreach ($tanggal as $d)
                        <li class="{{ $loop->first ? 'dekat' : '' }}" style="--i:{{ $loop->index }}">
                            <b>{{ $d->day }}</b>
                            <span>{{ $F::tanggal($d, 'M') }}</span>
                        </li>
                    @endforeach
                </ol>
            </div>
        </section>
    @endforeach

    <section class="jd-bagian" aria-labelledby="judul-event">
        <h2 id="judul-event">Event mendatang</h2>
        @if ($mendatang->isEmpty())
            <div class="jd-kosong">
                <p><strong>Belum ada event lain yang dijadwalkan.</strong></p>
                <p class="muted">Stand rutin tetap buka sesuai jadwal di atas. Kabar event baru akan muncul di sini.</p>
            </div>
        @else
            <ul class="jd-daftar">
                @foreach ($mendatang as $e)
                    <li style="--i:{{ $loop->index }}">
                        <div class="kal"><b>{{ $e->tanggal->day }}</b><span>{{ $F::tanggal($e->tanggal, 'M') }}</span></div>
                        <div class="isi">
                            <strong>{{ $e->nama }}</strong>
                            <span class="kecil muted">{{ $F::tanggal($e->tanggal, 'l') }}, {{ $e->jamLabel() }}</span>
                            <span class="kecil">{{ $e->lokasi }}, <a href="{{ $peta($e->lokasi) }}" target="_blank" rel="noopener">lihat peta</a></span>
                            @if ($e->keterangan)<span class="kecil muted">{{ $e->keterangan }}</span>@endif
                        </div>
                        <a class="btn pri" href="{{ route('keranjang.index', ['event' => $e->id]) }}">Pesan</a>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>

    @if ($lewat->isNotEmpty())
        <section class="jd-bagian" aria-labelledby="judul-lewat">
            <h2 id="judul-lewat" class="kecil-judul">Event yang sudah lewat</h2>
            <ul class="jd-lewat">
                @foreach ($lewat as $e)
                    <li><span class="tgl">{{ $F::tanggal($e->tanggal) }}</span><span>{{ $e->nama }}</span><span class="muted">{{ $e->lokasi }}</span></li>
                @endforeach
            </ul>
        </section>
    @endif
</div>
@endsection
