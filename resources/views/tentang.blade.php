@extends('layouts.kaba')
@section('title', 'Tentang')

@section('content')
<div class="wrap">
    <section class="blk stack" style="gap:28px">
        <div class="stack" style="max-width:720px">
            <div class="eyebrow">Tentang usaha</div>
            <h1>{{ $profil->nama_usaha }}</h1>
            <p class="muted" style="font-size:17px">{{ $profil->deskripsi }}</p>
        </div>

        <div class="grid2" style="gap:20px;align-items:start">
            <div class="card stack"><h3>Sejarah</h3>@include('partials.timeline')</div>
            <div class="stack">
                <div class="card stack" style="gap:10px">
                    <h3>Keunggulan</h3>
                    <ul style="margin:0;padding-left:20px">
                        @foreach ($profil->daftarKeunggulan() as $k)<li>{{ $k }}</li>@endforeach
                    </ul>
                </div>
                <div class="card stack" style="gap:6px">
                    <h3>Profil &amp; legalitas</h3>
                    <div><span class="muted">Pemilik:</span> {{ $profil->pemilik }}</div>
                    <div><span class="muted">Lokasi:</span> {{ $profil->alamat }}</div>
                    @if ($profil->nib)<div><span class="muted">NIB:</span> <span class="num">{{ $profil->nib }}</span> ({{ $profil->skala }})</div>@endif
                    <div><span class="muted">Kontak:</span> <a href="{{ \App\Support\Format::waLink($profil->kontak_wa) }}" target="_blank" rel="noopener">{{ $profil->kontak_wa }}</a> (WhatsApp)</div>
                </div>
            </div>
        </div>

        <div class="stack">
            <h2>Galeri</h2>
            <div class="gallery" tabindex="0">
                @foreach ($galeri as $g)
                    <figure><img src="{{ $g->url() }}" alt="{{ $g->caption }}"><figcaption>{{ $g->caption }}</figcaption></figure>
                @endforeach
            </div>
        </div>
    </section>
</div>
@endsection
