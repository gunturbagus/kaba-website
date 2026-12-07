@extends('layouts.kaba')
@section('title', 'Feedback')

@section('content')
<div class="wrap">
    <section class="blk stack" style="gap:22px">
        <div>
            <div class="eyebrow">Feedback</div>
            <h1>Penilaian &amp; masukan</h1>
            <p class="muted" style="margin-top:8px">Rata-rata {{ $rata ? number_format($rata, 1, ',', '.') : '–' }} dari 5 berdasarkan {{ $feedbacks->count() }} ulasan. Masukan Anda dipakai KABA untuk memperbaiki menu dan pelayanan.</p>
        </div>

        @auth
            @if (auth()->user()->isAdmin())
                <div class="card row between"><span>Akun admin mengelola feedback dari panel admin.</span><a class="btn" href="{{ url('/admin') }}">Panel admin</a></div>
            @else
                <form class="card stack" method="POST" action="{{ route('feedback.store') }}">
                    @csrf
                    <h2>Beri penilaian</h2>
                    <label class="f">Tentang
                        <select name="product_id" id="product_id">
                            <option value="">Pelayanan umum</option>
                            @foreach ($produk as $p)<option value="{{ $p->id }}" @selected((string) old('product_id') === (string) $p->id)>{{ $p->nama }}</option>@endforeach
                        </select>
                    </label>
                    <fieldset style="border:0;padding:0;margin:0">
                        <legend class="small" style="font-weight:700;margin-bottom:8px">Rating</legend>
                        <div class="seg">
                            @foreach ([5, 4, 3, 2, 1] as $n)
                                <label><input type="radio" name="rating" value="{{ $n }}" @checked((int) old('rating', 5) === $n)>{{ $n }} ★</label>
                            @endforeach
                        </div>
                    </fieldset>
                    <label class="f">Komentar<textarea name="komentar" id="komentar" required maxlength="500" placeholder="Ceritakan pengalaman Anda">{{ old('komentar') }}</textarea></label>
                    <div><button class="btn pri" type="submit">Kirim feedback</button></div>
                </form>
            @endif
        @else
            <div class="card row between"><span>Masuk sebagai pelanggan untuk memberi penilaian.</span><a class="btn pri" href="{{ route('login') }}">Masuk</a></div>
        @endauth

        <div class="grid3">
            @forelse ($feedbacks as $f)
                @include('partials.kartu-feedback', ['f' => $f])
            @empty
                <div class="card empty">Belum ada ulasan.</div>
            @endforelse
        </div>
    </section>
</div>
@endsection
