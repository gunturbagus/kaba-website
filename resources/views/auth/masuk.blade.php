@extends('layouts.kaba')
@section('title', 'Masuk')

@push('head')
<link rel="stylesheet" href="{{ \App\Support\Aset::url('css/auth.css') }}">
@endpush

@section('content')
<div class="wrap au-halaman">
    <div class="au-tata">
        <form class="au-form" method="POST" action="{{ route('login') }}">
            @csrf
            <h1>Masuk</h1>
            <p class="muted">Selamat datang kembali.</p>
            <div class="au-isian">
                <label for="email">Email</label>
                <input name="email" id="email" type="email" value="{{ old('email') }}" required autocomplete="email" @error('email') aria-invalid="true" @enderror>
            </div>
            @include('auth._sandi', ['id' => 'password', 'label' => 'Kata sandi', 'auto' => 'current-password'])
            <label class="au-ingat"><input type="checkbox" name="ingat" value="1"> Ingat saya</label>
            <button class="btn pri lg" type="submit">Masuk</button>
            <p class="au-pindah">Belum punya akun? <a href="{{ route('register') }}">Daftar sebagai pelanggan</a></p>
            <p class="kecil muted">Admin masuk lewat <a href="{{ url('/admin/login') }}">halaman admin</a>.</p>
        </form>
        @include('auth._samping')
    </div>
</div>
@endsection
