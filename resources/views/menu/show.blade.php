@extends('layouts.kaba')
@section('title', $p->nama)

@section('content')
<div class="wrap">
    <section class="blk">
        <a href="{{ route('menu.index') }}" class="small">← Kembali ke menu</a>
        <div class="detail" style="margin-top:16px">
            <div>
                @php $fotos = $p->photos->sortByDesc('is_utama')->values(); @endphp
                <div class="gal-main">@if ($fotos->first())<img id="foto-utama" src="{{ $fotos->first()->url() }}" alt="{{ $p->nama }}">@endif</div>
                @if ($fotos->count() > 1)
                    <div class="thumbs">
                        @foreach ($fotos as $k => $foto)
                            <button type="button" class="{{ $k === 0 ? 'on' : '' }}" onclick="document.getElementById('foto-utama').src='{{ $foto->url() }}';this.parentNode.querySelectorAll('button').forEach(b=>b.classList.remove('on'));this.classList.add('on')" aria-label="Foto {{ $k + 1 }}"><img src="{{ $foto->url() }}" alt=""></button>
                        @endforeach
                    </div>
                @endif
            </div>

            <form class="stack" method="POST" action="{{ route('keranjang.tambah') }}">
                @csrf
                <input type="hidden" name="product_id" value="{{ $p->id }}">
                <div class="row" style="gap:6px">
                    <span class="chip">{{ $p->kategori }}</span>
                    @if ($p->jenis === 'kerjasama')<span class="chip b">Produk kerjasama</span>@else<span class="chip k">Produk rumahan</span>@endif
                </div>
                <h1>{{ $p->nama }}</h1>
                <div class="price">{{ \App\Support\Format::rupiah($p->harga) }}</div>
                <p class="muted">{{ $p->deskripsi }}</p>

                @if ($p->daftarVarian())
                    <label class="f">Pilih rasa
                        <select name="varian" id="varian">
                            @foreach ($p->daftarVarian() as $v)<option>{{ $v }}</option>@endforeach
                        </select>
                    </label>
                @endif

                <div class="row">
                    <div class="qty">
                        <button type="button" data-step="-1" data-target="qty" aria-label="Kurangi">−</button>
                        <input name="qty" id="qty" type="number" min="1" max="99" value="1" aria-label="Jumlah">
                        <button type="button" data-step="1" data-target="qty" aria-label="Tambah">+</button>
                    </div>
                    @auth
                        @if (auth()->user()->isAdmin())
                            <span class="small muted">Akun admin tidak bisa memesan.</span>
                        @else
                            <button class="btn pri" type="submit">Tambah ke keranjang</button>
                        @endif
                    @else
                        <a class="btn pri" href="{{ route('login') }}">Masuk untuk memesan</a>
                    @endauth
                </div>

                <div class="note">
                    {{ $p->is_dikirim
                        ? 'Bisa diambil di stand atau dikirim. Pengiriman dilakukan sendiri oleh KABA lewat ojek online; ongkir dibicarakan via WhatsApp.'
                        : 'Menu ini hanya bisa diambil di stand karena mudah mencair.' }}
                </div>

                <div class="stack" style="gap:10px;margin-top:8px">
                    <h3>Ulasan menu ini</h3>
                    @forelse ($ulasan as $f)
                        @include('partials.kartu-feedback', ['f' => $f])
                    @empty
                        <p class="muted small">Belum ada ulasan.</p>
                    @endforelse
                </div>
            </form>
        </div>
    </section>
</div>
@endsection
