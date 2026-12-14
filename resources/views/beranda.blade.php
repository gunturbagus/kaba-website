@extends('layouts.kaba')

@push('head')
<link rel="stylesheet" href="{{ \App\Support\Aset::url('css/beranda.css') }}">
@endpush

@section('content')
@php
    $termurah = $produk->min('harga');
    $unggulan = $produk->first();
    $lainnya = $produk->slice(1);
    $hariIni = $slot && $slot['tanggal']->isToday();
@endphp

<section class="pembuka">
    <div class="wrap pembuka-isi">
        <div class="pembuka-teks">
            <h1>Puding karamel, es teh, dan es krim di Tugu Pahlawan.</h1>
            <p class="lead">Dibuat sendiri di rumah, dijual setiap Minggu pagi. Pesan dulu dari sini, lalu ambil di stand atau minta dikirim.</p>
            <div class="hero-tombol">
                <a class="btn pri lg" href="{{ route('menu.index') }}">Lihat menu</a>
                <a class="btn lg" href="{{ route('jadwal') }}">Jadwal dan lokasi</a>
            </div>
            @if ($slot)
                <a class="tiket" href="{{ route('jadwal') }}">
                    <span class="tgl"><b>{{ $slot['tanggal']->day }}</b>{{ \App\Support\Format::tanggal($slot['tanggal'], 'M') }}</span>
                    <span class="tiket-isi">
                        <strong>{{ $hariIni ? 'Buka hari ini' : 'Buka berikutnya' }}</strong>
                        <span>{{ \App\Support\Format::tanggal($slot['tanggal'], 'l') }}, {{ $slot['event']->jamLabel() }}</span>
                        <span class="kecil">{{ $slot['event']->lokasi }}</span>
                    </span>
                </a>
            @endif
        </div>
        <figure class="pembuka-foto">
            @if ($fotoUtama)<img src="{{ $fotoUtama->url() }}" alt="{{ $fotoUtama->caption }}">@endif
            @if ($termurah)
                <span class="stiker">Mulai dari <b>{{ \App\Support\Format::rupiah($termurah) }}</b></span>
            @endif
        </figure>
    </div>
</section>

<section class="bagian mint" aria-labelledby="cara-pesan">
    <div class="wrap">
        <h2 id="cara-pesan">Cara pesan</h2>
        <ol class="langkah">
            <li>
                <div class="langkah-atas">
                    <span class="no">1</span>
                    <span class="langkah-ikon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 7h12l-1 13H7L6 7Z"/><path d="M9 7a3 3 0 0 1 6 0"/></svg>
                    </span>
                </div>
                <div><h3>Pilih menu</h3><p>Pilih menu yang kamu mau dan masukkan ke keranjang. Untuk memesan, kamu perlu akun. Daftarnya sebentar.</p></div>
            </li>
            <li>
                <div class="langkah-atas">
                    <span class="no">2</span>
                    <span class="langkah-ikon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="5" y="4" width="14" height="17" rx="2"/><path d="M9 9h6M9 13h6M9 17h4"/></svg>
                    </span>
                </div>
                <div><h3>Buat pesanan</h3><p>Cek isi keranjang, pilih ambil atau kirim, lalu buat pesanan. Pesananmu tercatat di Riwayat Pesanan.</p></div>
            </li>
            <li>
                <div class="langkah-atas">
                    <span class="no">3</span>
                    <span class="langkah-ikon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9h18l-1.5 11h-15L3 9Z"/><path d="M3 9l2-5h14l2 5"/><path d="M9 20v-6h6v6"/></svg>
                    </span>
                </div>
                <div><h3>Ambil atau terima</h3><p>Ambil di stand pada hari Minggu dan bayar di sana, atau minta dikirim untuk menu yang bisa dikirim.</p></div>
            </li>
        </ol>
    </div>
</section>

<section class="bagian" aria-labelledby="judul-menu">
    <div class="wrap">
        <div class="kepala">
            <h2 id="judul-menu">Yang tersedia di stand</h2>
            <a class="btn" href="{{ route('menu.index') }}">Lihat semua menu</a>
        </div>
        <div class="papan">
            @if ($unggulan)
                <a class="unggulan" href="{{ route('menu.show', $unggulan) }}">
                    <span class="im">@if ($unggulan->fotoUtamaUrl())<img src="{{ $unggulan->fotoUtamaUrl() }}" alt="{{ $unggulan->nama }}" loading="lazy">@endif</span>
                    <span class="bd">
                        <span class="chip">{{ $unggulan->kategori }}</span>
                        <h3>{{ $unggulan->nama }}</h3>
                        <span class="desk">{{ \Illuminate\Support\Str::limit($unggulan->deskripsi, 110) }}</span>
                        <span class="baris-bawah">
                            <span class="harga">{{ \App\Support\Format::rupiah($unggulan->harga) }}</span>
                            <span class="kecil muted">{{ $unggulan->is_dikirim ? 'Bisa diambil atau dikirim' : 'Ambil di stand saja' }}</span>
                        </span>
                    </span>
                </a>
            @endif
            <div class="daftar">
                @foreach ($lainnya as $p)
                    <a class="item" href="{{ route('menu.show', $p) }}">
                        <span class="im">@if ($p->fotoUtamaUrl())<img src="{{ $p->fotoUtamaUrl() }}" alt="{{ $p->nama }}" loading="lazy">@endif</span>
                        <span class="teks">
                            <strong>{{ $p->nama }}</strong>
                            <span class="kecil muted">{{ $p->jenis === 'kerjasama' ? 'Produk kerjasama. ' : '' }}{{ $p->is_dikirim ? 'Bisa diambil atau dikirim' : 'Ambil di stand saja' }}</span>
                        </span>
                        <span class="harga">{{ \App\Support\Format::rupiah($p->harga) }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</section>

<section class="bagian mint" aria-labelledby="judul-tentang">
    <div class="wrap tentang">
        <div class="stack">
            <h2 id="judul-tentang">Dari bazar ke bazar, sampai punya stand tetap.</h2>
            <p class="muted">{{ $profil->deskripsi }}</p>
            <div><a class="btn" href="{{ route('tentang') }}">Baca sejarah lengkap</a></div>
        </div>
        <div class="linimasa" role="group" aria-label="Perjalanan singkat">@include('partials.timeline')</div>
    </div>
</section>

<section class="bagian" aria-labelledby="judul-ulasan">
    <div class="wrap ulasan">
        <div class="skor">
            <h2 id="judul-ulasan">Kata pelanggan</h2>
            @if ($ratingRata)
                <div class="angka" data-nilai="{{ number_format($ratingRata, 1, '.', '') }}">{{ number_format($ratingRata, 1, ',', '.') }}</div>
                <span class="stars" aria-label="Rata-rata {{ number_format($ratingRata, 1, ',', '.') }} dari 5">{{ str_repeat('★', (int) round($ratingRata)) }}{{ str_repeat('☆', 5 - (int) round($ratingRata)) }}</span>
                <p class="muted">dari 5, berdasarkan {{ $jumlahUlasan }} ulasan</p>
            @else
                <p class="muted">Belum ada ulasan. Jadilah yang pertama.</p>
            @endif
            <div><a class="btn" href="{{ route('feedback.index') }}">Beri feedback</a></div>
        </div>
        <div class="kutipan">
            @foreach ($feedbacks as $f)
                <figure>
                    <span class="stars" aria-label="{{ $f->rating }} dari 5">{{ str_repeat('★', $f->rating) }}{{ str_repeat('☆', 5 - $f->rating) }}</span>
                    <blockquote>{{ $f->komentar }}</blockquote>
                    <figcaption>{{ \Illuminate\Support\Str::before($f->user?->name ?? 'Pelanggan', ' ') }}, tentang {{ $f->product?->nama ?? 'pelayanan umum' }}</figcaption>
                </figure>
            @endforeach
        </div>
    </div>
</section>

<section class="ajakan">
    <div class="wrap ajakan-isi">
        <div>
            <h2>Sampai ketemu di Tugu Pahlawan.</h2>
            <p>Ada yang ingin ditanyakan sebelum memesan? Kami balas lewat WhatsApp.</p>
        </div>
        <div class="hero-tombol">
            <a class="btn lg putih" href="{{ route('menu.index') }}">Pesan sekarang</a>
            <a class="btn lg garis" href="{{ \App\Support\Format::waLink($profil->kontak_wa) }}" target="_blank" rel="noopener">Chat WhatsApp</a>
        </div>
    </div>
</section>
<script>
// Animasi ringan: muncul saat di-scroll dan angka rating menghitung naik. Dilewati bila pengguna mematikan animasi.
(function () {
    if (matchMedia('(prefers-reduced-motion: reduce)').matches || !('IntersectionObserver' in window)) return;
    var kelompok = ['.langkah li', '.papan .unggulan', '.papan .item', '.tentang > *', '.linimasa .it', '.skor > *', '.kutipan figure', '.ajakan-isi > *'];
    var io = new IntersectionObserver(function (daftar) {
        daftar.forEach(function (d) {
            if (!d.isIntersecting) return;
            d.target.classList.add('tampil');
            io.unobserve(d.target);
            if (d.target.classList.contains('angka')) hitungNaik(d.target);
        });
    }, { threshold: 0.15, rootMargin: '0px 0px -40px 0px' });
    kelompok.forEach(function (sel) {
        document.querySelectorAll(sel).forEach(function (el, i) {
            el.classList.add('rv');
            el.style.setProperty('--i', i % 4);
            io.observe(el);
        });
    });
    function hitungNaik(el) {
        var akhir = parseFloat(el.dataset.nilai);
        if (isNaN(akhir)) return;
        var mulai = performance.now(), lama = 900;
        (function langkah(t) {
            var k = Math.min(1, (t - mulai) / lama), e = 1 - Math.pow(1 - k, 3);
            el.textContent = (akhir * e).toFixed(1).replace('.', ',');
            if (k < 1) requestAnimationFrame(langkah);
        })(mulai);
    }
})();
</script>
@endsection
