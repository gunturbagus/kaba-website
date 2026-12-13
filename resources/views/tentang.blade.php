@extends('layouts.kaba')
@section('title', 'Tentang')

@push('head')
<link rel="stylesheet" href="{{ \App\Support\Aset::url('css/tentang.css') }}">
@endpush

@section('content')
@php $foto = $galeri->first(); @endphp

<section class="tt-pembuka">
    <div class="wrap tt-pembuka-isi">
        <div class="tt-teks">
            <h1>{{ $profil->nama_usaha }}</h1>
            <p class="lead">{{ $profil->deskripsi }}</p>
            <div class="tt-tombol">
                <a class="btn pri lg" href="{{ route('menu.index') }}">Lihat menu</a>
                <a class="btn lg" href="{{ route('jadwal') }}">Jadwal dan lokasi</a>
            </div>
        </div>
        @if ($foto)
            <figure class="tt-foto"><img src="{{ $foto->url() }}" alt="{{ $foto->caption }}"></figure>
        @endif
    </div>
</section>

<section class="bagian mint" aria-labelledby="judul-keunggulan">
    <div class="wrap">
        <h2 id="judul-keunggulan">Keunggulan KABA</h2>
        <ul class="tt-unggul">
            @foreach ($profil->daftarKeunggulan() as $k)
                <li style="--i:{{ $loop->index }}">
                    <svg viewBox="0 0 24 24" width="28" height="28" aria-hidden="true"><circle cx="12" cy="12" r="12" fill="currentColor"/><path d="M7 12.5l3.2 3.2L17 9" fill="none" stroke="#fff" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    <span>{{ $k }}</span>
                </li>
            @endforeach
        </ul>
    </div>
</section>

<section class="bagian" aria-labelledby="judul-sejarah">
    <div class="wrap tt-sejarah">
        <h2 id="judul-sejarah">Perjalanan KABA</h2>
        <div class="tt-linimasa">@include('partials.timeline')</div>
    </div>
</section>

@if ($galeri->isNotEmpty())
<section class="bagian mint" aria-labelledby="judul-galeri">
    <div class="wrap">
        <h2 id="judul-galeri">Galeri</h2>
        <div class="tt-galeri" tabindex="0" aria-label="Galeri foto, geser ke samping">
            @foreach ($galeri as $g)
                <figure><img src="{{ $g->url() }}" alt="{{ $g->caption }}" loading="lazy"><figcaption>{{ $g->caption }}</figcaption></figure>
            @endforeach
        </div>
    </div>
</section>
@endif

<section class="bagian" aria-labelledby="judul-profil">
    <div class="wrap tt-profil">
        <h2 id="judul-profil">Profil dan legalitas</h2>
        <dl>
            <div><dt>Pemilik</dt><dd>{{ $profil->pemilik }}</dd></div>
            <div><dt>Lokasi</dt><dd>{{ $profil->alamat }}</dd></div>
            @if ($profil->nib)<div><dt>NIB</dt><dd><span class="num">{{ $profil->nib }}</span>, {{ $profil->skala }}</dd></div>@endif
            <div><dt>Kontak</dt><dd><a class="btn sm" href="{{ \App\Support\Format::waLink($profil->kontak_wa) }}" target="_blank" rel="noopener">Chat WhatsApp {{ $profil->kontak_wa }}</a></dd></div>
        </dl>
    </div>
</section>

<section class="ajakan">
    <div class="wrap ajakan-isi">
        <div>
            <h2>Siap mencoba puding karamel kami?</h2>
            <p>Pesan dulu dari website, lalu ambil di stand pada hari Minggu.</p>
        </div>
        <div class="tt-tombol">
            <a class="btn lg putih" href="{{ route('menu.index') }}">Lihat menu</a>
            <a class="btn lg garis" href="{{ route('jadwal') }}">Jadwal dan lokasi</a>
        </div>
    </div>
</section>
@endsection
