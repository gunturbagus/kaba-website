@extends('layouts.kaba')
@section('title', 'Menu')

@push('head')
<link rel="stylesheet" href="{{ \App\Support\Aset::url('css/menu.css') }}">
@endpush

@section('content')
<div class="wrap menu-halaman">
    <div class="menu-kepala">
        <div>
            <h1>Menu KABA</h1>
            <p class="muted">Pilih yang kamu mau, lalu pesan. Ambil di stand setiap Minggu atau minta dikirim untuk menu yang bisa dikirim.</p>
        </div>
        <form class="cari" method="GET" action="{{ route('menu.index') }}" role="search">
            <input type="hidden" name="filter" value="{{ $filter }}">
            <label for="q" class="sr">Cari menu</label>
            <input id="q" type="search" name="q" value="{{ $q }}" placeholder="Cari menu, misalnya puding atau durian">
            <button class="btn pri" type="submit">Cari</button>
        </form>
    </div>

    <nav class="saring" aria-label="Saring menu">
        @foreach (['semua' => 'Semua', 'rumahan' => 'Produk rumahan', 'kerjasama' => 'Produk kerjasama', 'kirim' => 'Bisa dikirim'] as $k => $label)
            <a href="{{ route('menu.index', ['filter' => $k, 'q' => $q ?: null]) }}" class="{{ $filter === $k ? 'on' : '' }}" @if ($filter === $k) aria-current="true" @endif>{{ $label }}</a>
        @endforeach
        <span class="jumlah muted" aria-live="polite">{{ $produk->count() }} menu</span>
    </nav>

    @if ($produk->isEmpty())
        <div class="kosong">
            <h2>Belum ada menu yang cocok</h2>
            <p class="muted">{{ $q !== '' ? 'Tidak ada menu untuk "'.$q.'". Coba kata kunci lain, atau tampilkan semua menu.' : 'Belum ada menu pada kelompok ini. Coba kelompok lain.' }}</p>
            <a class="btn pri" href="{{ route('menu.index') }}">Tampilkan semua menu</a>
        </div>
    @else
        <div class="kisi">
            @foreach ($produk as $p)
                @include('partials.kartu-produk', ['p' => $p, 'i' => $loop->index])
            @endforeach
        </div>
    @endif
</div>
@endsection
