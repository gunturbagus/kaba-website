@php
    $profilFooter = \App\Models\BusinessProfile::utama();
    $jumlahKeranjang = collect(session('keranjang', []))->sum('qty');
    $u = auth()->user();
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@hasSection('title')@yield('title') · @endif{{ $profilFooter->nama_usaha }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700&family=Gabarito:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ \App\Support\Aset::url('css/kaba.css') }}">
    @stack('head')
</head>
<body>
<header class="top">
    <div class="wrap">
        <a class="logo" href="{{ route('beranda') }}" aria-label="{{ $profilFooter->nama_usaha }}, beranda"><b>kaba</b><span>Food &amp; Beverage</span></a>
        <nav class="nav" aria-label="Menu utama">
            <a href="{{ route('beranda') }}" class="{{ request()->routeIs('beranda') ? 'on' : '' }}">Beranda</a>
            <a href="{{ route('tentang') }}" class="{{ request()->routeIs('tentang') ? 'on' : '' }}">Tentang</a>
            <a href="{{ route('menu.index') }}" class="{{ request()->routeIs('menu.*') ? 'on' : '' }}">Menu</a>
            <a href="{{ route('jadwal') }}" class="{{ request()->routeIs('jadwal') ? 'on' : '' }}">Jadwal &amp; Lokasi</a>
            <a href="{{ route('langganan.index') }}" class="{{ request()->routeIs('langganan.*') ? 'on' : '' }}">Langganan</a>
            <a href="{{ route('feedback.index') }}" class="{{ request()->routeIs('feedback.*') ? 'on' : '' }}">Feedback</a>
            @if ($u && ! $u->isAdmin())
                <a href="{{ route('riwayat.index') }}" class="{{ request()->routeIs('riwayat.*') ? 'on' : '' }}">Riwayat Pesanan</a>
            @endif
            @if ($u && $u->isAdmin())
                <a href="{{ url('/admin') }}">Panel Admin</a>
            @endif
        </nav>
        <div class="who">
            @if ($u && ! $u->isAdmin())
                <a class="btn sm cartbtn" href="{{ route('keranjang.index') }}">Keranjang @if ($jumlahKeranjang)<span class="badge">{{ $jumlahKeranjang }}</span>@endif</a>
            @endif
            @auth
                <span class="small muted" style="max-width:140px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap" title="{{ $u->name }}">{{ \Illuminate\Support\Str::before($u->name, ' ') ?: $u->name }}</span>
                <form method="POST" action="{{ route('logout') }}" class="inline">@csrf<button class="btn sm ghost" type="submit">Keluar</button></form>
            @else
                <a class="btn sm pri" href="{{ route('login') }}">Masuk</a>
            @endauth
        </div>
    </div>
</header>

@if (session('ok') || session('info'))
    <div class="alert"><div class="note">{{ session('ok') ?? session('info') }}</div></div>
@endif
@if ($errors->any())
    <div class="alert"><div class="note err">@foreach ($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div></div>
@endif

@yield('content')

<footer>
    <div class="wrap">
        <div>
            <b style="color:var(--ink)">{{ $profilFooter->nama_usaha }}</b><br>
            {{ $profilFooter->alamat }}<br>
            WhatsApp: <a href="{{ \App\Support\Format::waLink($profilFooter->kontak_wa) }}" target="_blank" rel="noopener">{{ $profilFooter->kontak_wa }}</a>
        </div>
        <div>
            @if ($profilFooter->nib)NIB {{ $profilFooter->nib }} · {{ $profilFooter->skala }}<br>@endif
            Pengiriman dilakukan mandiri oleh mitra via ojek online.
        </div>
    </div>
</footer>

<script>
    // Tampilkan isian sesuai metode serah (ambil di stand / dikirim)
    document.addEventListener('change', function (e) {
        if (e.target.name === 'metode_serah' && e.target.form) e.target.form.dataset.metode = e.target.value;
    });
    // Tombol + / − jumlah di halaman detail menu
    document.querySelectorAll('[data-step]').forEach(function (b) {
        b.addEventListener('click', function () {
            var i = document.getElementById(b.dataset.target);
            var min = i.min === '' ? 1 : Number(i.min), max = Number(i.max) || 99;
            i.value = Math.max(min, Math.min(max, (parseInt(i.value, 10) || 0) + parseInt(b.dataset.step, 10)));
        });
    });
</script>
</body>
</html>
