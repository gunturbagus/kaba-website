@extends('layouts.kaba')
@section('title', 'Masuk')

@section('content')
<div class="wrap">
    <section class="blk" style="display:grid;place-items:center">
        <form class="card stack" method="POST" action="{{ route('login') }}" style="width:100%;max-width:440px">
            @csrf
            <h2>Masuk</h2>
            <label class="f">Email<input name="email" id="email" type="email" value="{{ old('email') }}" required autocomplete="email"></label>
            <label class="f">Kata sandi<input name="password" id="password" type="password" required autocomplete="current-password"></label>
            <label class="row" style="gap:6px;font-size:14px"><input type="checkbox" name="ingat" value="1"> Ingat saya</label>
            <button class="btn pri" type="submit">Masuk</button>
            <p class="small muted">Belum punya akun? <a href="{{ route('register') }}">Daftar sebagai pelanggan</a>. Admin juga bisa masuk lewat halaman ini.</p>
        </form>
    </section>
</div>
@endsection
