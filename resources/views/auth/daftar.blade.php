@extends('layouts.kaba')
@section('title', 'Daftar')

@push('head')
<link rel="stylesheet" href="{{ \App\Support\Aset::url('css/auth.css') }}">
@endpush

@section('content')
<div class="wrap au-halaman">
    <div class="au-tata">
        <form class="au-form" method="POST" action="{{ route('register') }}">
            @csrf
            <h1>Buat akun</h1>
            <p class="muted">Cukup sekali, lalu kamu bisa langsung memesan.</p>
            <div class="au-isian">
                <label for="name">Nama lengkap</label>
                <input name="name" id="name" value="{{ old('name') }}" required autocomplete="name" @error('name') aria-invalid="true" @enderror>
            </div>
            <div class="au-isian">
                <label for="email">Email</label>
                <input name="email" id="email" type="email" value="{{ old('email') }}" required autocomplete="email" @error('email') aria-invalid="true" @enderror>
            </div>
            <div class="au-isian">
                <label for="no_wa">Nomor WhatsApp</label>
                <input name="no_wa" id="no_wa" value="{{ old('no_wa') }}" required inputmode="tel" autocomplete="tel" placeholder="Contoh: 081234567890" aria-describedby="wa-bantuan" @error('no_wa') aria-invalid="true" @enderror>
                <span class="bantuan" id="wa-bantuan">Dipakai untuk menghubungimu soal pesanan.</span>
            </div>
            @include('auth._sandi', ['id' => 'password', 'label' => 'Kata sandi', 'auto' => 'new-password', 'min' => 6, 'bantuan' => 'Minimal 6 karakter.'])
            @include('auth._sandi', ['id' => 'password_confirmation', 'label' => 'Ulangi kata sandi', 'auto' => 'new-password', 'min' => 6])
            <button class="btn pri lg" type="submit">Daftar dan masuk</button>
            <p class="au-pindah">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
        </form>
        @include('auth._samping')
    </div>
</div>
@endsection
