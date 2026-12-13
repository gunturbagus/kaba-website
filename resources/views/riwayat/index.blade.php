@extends('layouts.kaba')
@section('title', 'Riwayat Pesanan')

@push('head')
<link rel="stylesheet" href="{{ \App\Support\Aset::url('css/riwayat.css') }}">
@endpush

@section('content')
@php
    [$datang, $lalu] = $pesanan->partition(fn ($o) => $o->tanggal_serah->gte(today()));
    $datang = $datang->reverse()->values(); // yang paling dekat di atas
@endphp
<div class="wrap rw-halaman">
    <div class="rw-kepala">
        <div>
            <h1>Riwayat pesanan</h1>
            <p class="muted">Status pesanan tidak dilacak di website. Untuk menanyakannya, hubungi kami lewat WhatsApp.</p>
        </div>
        <a class="btn" href="{{ \App\Support\Format::waLink($profil->kontak_wa, 'Halo KABA, saya mau tanya pesanan saya.') }}" target="_blank" rel="noopener">Tanya via WhatsApp</a>
    </div>

    @if ($pesanan->isEmpty())
        <div class="rw-kosong">
            <h2>Belum ada pesanan</h2>
            <p class="muted">Pesanan yang kamu buat akan muncul di sini.</p>
            <a class="btn pri lg" href="{{ route('menu.index') }}">Lihat menu</a>
        </div>
    @else
        @foreach (['Akan datang' => $datang, 'Sebelumnya' => $lalu] as $judul => $daftar)
            @if ($daftar->isNotEmpty())
                <section class="rw-bagian">
                    <h2>{{ $judul }}</h2>
                    <ul class="rw-daftar">
                        @foreach ($daftar as $o)
                            @include('partials.kartu-pesanan', ['o' => $o, 'i' => min($loop->index, 6)])
                        @endforeach
                    </ul>
                </section>
            @endif
        @endforeach
    @endif
</div>
@endsection
