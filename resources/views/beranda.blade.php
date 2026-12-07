@extends('layouts.kaba')

@section('content')
<div class="wrap">
    <section class="hero">
        <div>
            <div class="eyebrow">Dessert rumahan Surabaya</div>
            <h1 style="margin-top:10px">Puding karamel, es teh, dan es krim di Tugu Pahlawan.</h1>
            <p class="lead">{{ $profil->tagline }} Pesan dulu dari sini, lalu ambil di stand atau minta dikirim.</p>
            <div class="row" style="margin-top:22px">
                <a class="btn pri" href="{{ route('menu.index') }}">Lihat Menu</a>
                <a class="btn" href="{{ route('jadwal') }}">Jadwal &amp; Lokasi</a>
            </div>
            @if ($slot)
                <div class="next">
                    <div class="d">{{ $slot['tanggal']->day }}<small>{{ \App\Support\Format::tanggal($slot['tanggal'], 'M') }}</small></div>
                    <div>
                        <b>{{ \App\Support\Format::tanggal($slot['tanggal'], 'l') }}, {{ $slot['event']->jamLabel() }}</b>
                        <div class="small muted">{{ $slot['event']->nama }} · {{ $slot['event']->lokasi }}</div>
                    </div>
                </div>
            @endif
        </div>
        <div class="ph">@if ($fotoUtama)<img src="{{ $fotoUtama->url() }}" alt="{{ $fotoUtama->caption }}">@endif</div>
    </section>

    <section class="blk">
        <div class="head">
            <div><div class="eyebrow">Menu</div><h2>Yang tersedia di stand</h2></div>
            <a class="btn sm" href="{{ route('menu.index') }}">Semua menu</a>
        </div>
        <div class="pgrid">
            @foreach ($produk as $p)
                @include('partials.kartu-produk', ['p' => $p])
            @endforeach
        </div>
    </section>

    <section class="blk" style="padding-top:8px">
        <div class="grid2" style="gap:28px;align-items:start">
            <div class="stack">
                <div class="eyebrow">Tentang kami</div>
                <h2>Dari bazar ke bazar, sampai punya stand tetap.</h2>
                <p class="muted">{{ $profil->deskripsi }}</p>
                <div><a class="btn sm" href="{{ route('tentang') }}">Baca sejarah lengkap</a></div>
            </div>
            <div class="card stack"><h3>Perjalanan singkat</h3>@include('partials.timeline')</div>
        </div>
    </section>

    <section class="blk" style="padding-top:8px">
        <div class="head">
            <div>
                <div class="eyebrow">Kata pelanggan</div>
                <h2>{{ $ratingRata ? number_format($ratingRata, 1, ',', '.') : '–' }} dari 5 <span class="muted" style="font-size:16px;font-weight:600">· {{ $jumlahUlasan }} ulasan</span></h2>
            </div>
            <a class="btn sm" href="{{ route('feedback.index') }}">Beri feedback</a>
        </div>
        <div class="grid3">
            @foreach ($feedbacks as $f)
                @include('partials.kartu-feedback', ['f' => $f])
            @endforeach
        </div>
    </section>
</div>
@endsection
