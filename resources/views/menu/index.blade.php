@extends('layouts.kaba')
@section('title', 'Menu')

@section('content')
<div class="wrap">
    <section class="blk">
        <div class="head">
            <div><div class="eyebrow">Katalog</div><h1>Menu KABA</h1></div>
            <form method="GET" action="{{ route('menu.index') }}" style="min-width:240px;flex:0 1 320px">
                <input type="hidden" name="filter" value="{{ $filter }}">
                <label class="f"><span class="muted">Cari menu</span><input id="q" type="search" name="q" value="{{ $q }}" placeholder="mis. puding, durian"></label>
            </form>
        </div>
        <div class="seg" style="margin-bottom:20px">
            @foreach (['semua' => 'Semua', 'rumahan' => 'Produk rumahan', 'kerjasama' => 'Produk kerjasama', 'kirim' => 'Bisa dikirim'] as $k => $label)
                <a href="{{ route('menu.index', ['filter' => $k, 'q' => $q ?: null]) }}" class="btn sm {{ $filter === $k ? 'pri' : '' }}">{{ $label }}</a>
            @endforeach
        </div>
        @if ($produk->isEmpty())
            <div class="card empty">Tidak ada menu yang cocok. Coba kata kunci lain.</div>
        @else
            <div class="pgrid">
                @foreach ($produk as $p)
                    @include('partials.kartu-produk', ['p' => $p])
                @endforeach
            </div>
        @endif
    </section>
</div>
@endsection
