@extends('layouts.kaba')
@section('title', 'Daftar')

@section('content')
<div class="wrap">
    <section class="blk" style="display:grid;place-items:center">
        <form class="card stack" method="POST" action="{{ route('register') }}" style="width:100%;max-width:440px">
            @csrf
            <h2>Daftar akun pelanggan</h2>
            <label class="f">Nama lengkap<input name="name" id="name" value="{{ old('name') }}" required></label>
            <label class="f">Email<input name="email" id="email" type="email" value="{{ old('email') }}" required></label>
            <label class="f">Nomor WhatsApp<input name="no_wa" id="no_wa" value="{{ old('no_wa') }}" required inputmode="tel" placeholder="08xx"></label>
            <label class="f">Kata sandi (min. 6 karakter)<input name="password" id="password" type="password" minlength="6" required></label>
            <label class="f">Ulangi kata sandi<input name="password_confirmation" id="password_confirmation" type="password" minlength="6" required></label>
            <button class="btn pri" type="submit">Daftar &amp; masuk</button>
            <p class="small muted">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a></p>
        </form>
    </section>
</div>
@endsection
