@extends('layouts.kaba')
@section('title', $p->nama)

@push('head')
<link rel="stylesheet" href="{{ \App\Support\Aset::url('css/menu.css') }}">
@endpush

@section('content')
@php $fotos = $p->photos->sortByDesc('is_utama')->values(); @endphp
<div class="wrap menu-halaman">
    <nav class="remah" aria-label="Posisi halaman"><a href="{{ route('menu.index') }}">Menu</a><span aria-hidden="true">/</span><span>{{ $p->nama }}</span></nav>

    <div class="rincian">
        <div class="galeri">
            <div class="foto-besar">@if ($fotos->first())<img id="foto-utama" src="{{ $fotos->first()->url() }}" alt="{{ $p->nama }}">@endif</div>
            @if ($fotos->count() > 1)
                <div class="kecil-foto">
                    @foreach ($fotos as $k => $foto)
                        <button type="button" class="{{ $k === 0 ? 'on' : '' }}" onclick="document.getElementById('foto-utama').src='{{ $foto->url() }}';this.parentNode.querySelectorAll('button').forEach(b=>b.classList.remove('on'));this.classList.add('on')" aria-label="Lihat foto {{ $k + 1 }}"><img src="{{ $foto->url() }}" alt=""></button>
                    @endforeach
                </div>
            @endif
        </div>

        <form class="info" method="POST" action="{{ route('keranjang.tambah') }}">
            @csrf
            <input type="hidden" name="product_id" value="{{ $p->id }}">
            <div class="row" style="gap:6px">
                <span class="chip">{{ $p->kategori }}</span>
                @if ($p->jenis === 'kerjasama')<span class="chip b">Produk kerjasama</span>@else<span class="chip k">Produk rumahan</span>@endif
            </div>
            <h1>{{ $p->nama }}</h1>
            <div><span class="harga besar">{{ \App\Support\Format::rupiah($p->harga) }}</span></div>
            <p class="deskripsi">{{ $p->deskripsi }}</p>

            @if ($p->daftarVarian())
                <fieldset class="rasa">
                    <legend>Pilih rasa</legend>
                    <div class="seg">
                        @foreach ($p->daftarVarian() as $k => $v)
                            <label><input type="radio" name="varian" value="{{ $v }}" {{ $k === 0 ? 'checked' : '' }}>{{ $v }}</label>
                        @endforeach
                    </div>
                </fieldset>
            @endif

            <div class="pesan">
                <div class="qty">
                    <button type="button" data-step="-1" data-target="qty" aria-label="Kurangi jumlah">−</button>
                    <input name="qty" id="qty" type="number" min="1" max="99" value="1" aria-label="Jumlah">
                    <button type="button" data-step="1" data-target="qty" aria-label="Tambah jumlah">+</button>
                </div>
                @auth
                    @if (auth()->user()->isAdmin())
                        <span class="small muted">Akun admin tidak bisa memesan.</span>
                    @else
                        <button class="btn pri lg" type="submit">Tambah ke keranjang</button>
                    @endif
                @else
                    <a class="btn pri lg" href="{{ route('login') }}">Masuk untuk memesan</a>
                @endauth
            </div>

            <div class="serah">
                <strong>{{ $p->is_dikirim ? 'Bisa diambil atau dikirim' : 'Ambil di stand saja' }}</strong>
                <span>{{ $p->is_dikirim
                    ? 'Ambil di stand hari Minggu, atau minta dikirim. Pengiriman dilakukan sendiri oleh KABA lewat ojek online, dan ongkirnya dibicarakan lewat WhatsApp.'
                    : 'Menu ini hanya bisa diambil di stand karena mudah mencair.' }}</span>
            </div>
        </form>
    </div>

    <section class="ulasan-menu" aria-labelledby="judul-ulasan-menu">
        <h2 id="judul-ulasan-menu">Ulasan menu ini</h2>
        @forelse ($ulasan as $f)
            <figure>
                <span class="stars" aria-label="{{ $f->rating }} dari 5">{{ str_repeat('★', $f->rating) }}{{ str_repeat('☆', 5 - $f->rating) }}</span>
                <blockquote>{{ $f->komentar }}</blockquote>
                <figcaption>{{ \Illuminate\Support\Str::before($f->user?->name ?? 'Pelanggan', ' ') }}</figcaption>
            </figure>
        @empty
            <p class="muted">Belum ada ulasan untuk menu ini. <a href="{{ route('feedback.index') }}">Jadilah yang pertama memberi feedback</a>.</p>
        @endforelse
    </section>
</div>
@endsection
