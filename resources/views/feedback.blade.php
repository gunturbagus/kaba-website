@extends('layouts.kaba')
@section('title', 'Feedback')

@push('head')
<link rel="stylesheet" href="{{ \App\Support\Aset::url('css/feedback.css') }}">
@endpush

@section('content')
@php
    $jumlah = $feedbacks->count();
    $sebaran = $feedbacks->countBy('rating');
@endphp
<div class="wrap fb-halaman">
    <div class="fb-kepala">
        <div>
            <h1>Ceritakan pengalamanmu</h1>
            <p class="muted">Masukan kamu dipakai KABA untuk memperbaiki menu dan pelayanan.</p>
        </div>

        @if ($jumlah)
            <div class="fb-skor">
                <div class="angka-baris">
                    <span class="angka">{{ number_format($rata, 1, ',', '.') }}</span>
                    <span><span class="stars" aria-hidden="true">{{ str_repeat('★', (int) round($rata)) }}{{ str_repeat('☆', 5 - (int) round($rata)) }}</span><span class="kecil muted">dari 5, berdasarkan {{ $jumlah }} ulasan</span></span>
                </div>
                <ul aria-label="Sebaran rating">
                    @foreach ([5, 4, 3, 2, 1] as $n)
                        <li>
                            <span>{{ $n }} ★</span>
                            <span class="batang" aria-hidden="true"><i style="width:{{ round(($sebaran[$n] ?? 0) / $jumlah * 100) }}%"></i></span>
                            <span>{{ $sebaran[$n] ?? 0 }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    @auth
        @if (auth()->user()->isAdmin())
            <div class="fb-ajak"><p>Akun admin mengelola feedback dari panel admin.</p><a class="btn pri lg" href="{{ url('/admin') }}">Panel admin</a></div>
        @else
            <form class="fb-form" method="POST" action="{{ route('feedback.store') }}">
                @csrf
                <h2>Beri penilaian</h2>
                <fieldset>
                    <legend>Rating</legend>
                    {{-- urutan 5 ke 1, dibalik oleh CSS, agar bintang di kiri ikut menyala --}}
                    <div class="bintang">
                        @foreach ([5, 4, 3, 2, 1] as $n)
                            <input type="radio" name="rating" id="rating-{{ $n }}" value="{{ $n }}" @checked((int) old('rating', 5) === $n)>
                            <label for="rating-{{ $n }}" title="{{ $n }} dari 5"><span aria-hidden="true">★</span><span class="sr">{{ $n }} dari 5</span></label>
                        @endforeach
                    </div>
                </fieldset>
                <label class="f">Tentang
                    <select name="product_id" id="product_id">
                        <option value="">Pelayanan umum</option>
                        @foreach ($produk as $p)<option value="{{ $p->id }}" @selected((string) old('product_id') === (string) $p->id)>{{ $p->nama }}</option>@endforeach
                    </select>
                </label>
                <label class="f">Komentar<textarea name="komentar" id="komentar" required maxlength="500" placeholder="Apa yang kamu suka, atau apa yang perlu diperbaiki?">{{ old('komentar') }}</textarea></label>
                <button class="btn pri lg" type="submit">Kirim feedback</button>
            </form>
        @endif
    @else
        <div class="fb-ajak"><p>Masuk sebagai pelanggan untuk memberi penilaian.</p><a class="btn pri lg" href="{{ route('login') }}">Masuk</a></div>
    @endauth

    <section class="fb-ulasan" aria-labelledby="judul-ulasan">
        <h2 id="judul-ulasan">Kata pelanggan</h2>
        @forelse ($feedbacks as $f)
            @if ($loop->first)<div class="fb-kolom">@endif
                <figure>
                    <span class="stars" aria-label="{{ $f->rating }} dari 5">{{ str_repeat('★', $f->rating) }}{{ str_repeat('☆', 5 - $f->rating) }}</span>
                    <blockquote>{{ $f->komentar }}</blockquote>
                    <figcaption>{{ \Illuminate\Support\Str::before($f->user?->name ?? 'Pelanggan', ' ') }}, tentang {{ $f->product?->nama ?? 'pelayanan umum' }}</figcaption>
                </figure>
            @if ($loop->last)</div>@endif
        @empty
            <p class="muted">Belum ada ulasan. Jadilah yang pertama.</p>
        @endforelse
    </section>
</div>
@endsection
