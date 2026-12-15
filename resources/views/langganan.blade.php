@extends('layouts.kaba')
@section('title', 'Langganan')

@push('head')
<link rel="stylesheet" href="{{ \App\Support\Aset::url('css/langganan.css') }}">
@endpush

@php
    $F = \App\Support\Format::class;
    $metode = old('metode_serah', 'ambil');
    $hariDipilih = old('hari', ['minggu']);
    $pelanggan = $user && $user->role === 'pelanggan';
@endphp

@section('content')
<div class="wrap lg-halaman">
    <div class="lg-kepala">
        <h1>Pesan rutin, cukup diatur sekali</h1>
        <p class="muted">Pilih menu, hari, dan cara terima. Contoh: puding karamel 2 cup setiap Minggu, diambil di Tugu Pahlawan. Pesanan dibuat otomatis sehari sebelumnya.</p>
    </div>

    @if (! $pelanggan)
        <ol class="lg-langkah">
            <li><span>1</span><div><strong>Pilih menu dan jumlah</strong><p>Bisa lebih dari satu menu dalam satu langganan.</p></div></li>
            <li><span>2</span><div><strong>Tentukan hari dan periode</strong><p>Atur kapan mulai dan kapan berakhir.</p></div></li>
            <li><span>3</span><div><strong>Jeda atau batalkan kapan saja</strong><p>Semuanya diatur dari halaman ini.</p></div></li>
        </ol>
        <div class="lg-masuk">
            <p>{{ $user ? 'Akun admin melihat daftar langganan di panel admin.' : 'Masuk sebagai pelanggan untuk membuat langganan.' }}</p>
            @if ($user)
                <a class="btn pri lg" href="{{ url('/admin') }}">Panel admin</a>
            @else
                <a class="btn pri lg" href="{{ route('login') }}">Masuk</a>
                <a class="btn lg" href="{{ route('register') }}">Buat akun</a>
            @endif
        </div>
    @else
        @if ($langganan->isNotEmpty())
            <section class="lg-bagian" aria-labelledby="judul-saya">
                <h2 id="judul-saya">Langganan saya</h2>
                <ul class="lg-daftar">
                    @foreach ($langganan as $s)
                        <li class="lg-kartu {{ $s->status }}" style="--i:{{ min($loop->index, 6) }}">
                            <div class="atas">
                                <strong>Setiap {{ $F::HARI_LABEL[$s->hari] ?? $s->hari }}</strong>
                                <span class="chip {{ ['aktif' => 'g', 'dijeda' => 'a', 'dibatalkan' => 'r'][$s->status] ?? '' }}">{{ $F::STATUS_LANGGANAN[$s->status] ?? $s->status }}</span>
                            </div>
                            <p class="isi">{{ $s->ringkasanItem() }}</p>
                            <p class="kecil muted">{{ $s->metode_serah === 'ambil' ? 'Ambil di '.$s->event?->lokasi : 'Dikirim ke '.$s->alamat_pengiriman }}</p>
                            <p class="kecil muted">{{ $F::tanggal($s->tanggal_mulai, 'j M') }} sampai {{ $F::tanggal($s->tanggal_akhir, 'j M Y') }}</p>
                            @if (in_array($s->status, ['aktif', 'dijeda']))
                                <div class="aksi">
                                    <form method="POST" action="{{ route('langganan.status', $s) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="{{ $s->status === 'aktif' ? 'dijeda' : 'aktif' }}"><button class="btn sm" type="submit">{{ $s->status === 'aktif' ? 'Jeda' : 'Lanjutkan' }}</button></form>
                                    <form method="POST" action="{{ route('langganan.status', $s) }}" onsubmit="return confirm('Batalkan langganan ini? Pesanan otomatis berikutnya tidak akan dibuat.')">@csrf @method('PATCH')<input type="hidden" name="status" value="dibatalkan"><button class="btn sm ghost danger" type="submit">Batalkan</button></form>
                                </div>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </section>
        @endif

        <form class="lg-form" method="POST" action="{{ route('langganan.store') }}" data-metode="{{ $metode }}">
            @csrf
            <h2>Buat langganan baru</h2>

            <fieldset>
                <legend>Menu dan jumlah tiap kali pesan</legend>
                @foreach ($produk as $p)
                    <div class="lg-menu">
                        <div>
                            <strong>{{ $p->nama }}</strong>
                            <span class="kecil muted">{{ $F::rupiah($p->harga) }}{{ $p->is_dikirim ? '' : ', ambil di stand saja' }}</span>
                        </div>
                        <div class="qty">
                            <button type="button" data-step="-1" data-target="qty_{{ $p->id }}" aria-label="Kurangi {{ $p->nama }}">−</button>
                            <input type="number" min="0" max="50" name="qty[{{ $p->id }}]" id="qty_{{ $p->id }}" value="{{ old('qty.'.$p->id, 0) }}" aria-label="Jumlah {{ $p->nama }}">
                            <button type="button" data-step="1" data-target="qty_{{ $p->id }}" aria-label="Tambah {{ $p->nama }}">+</button>
                        </div>
                    </div>
                @endforeach
            </fieldset>

            <fieldset>
                <legend>Cara menerima</legend>
                <div class="seg">
                    <label><input type="radio" name="metode_serah" value="ambil" @checked($metode === 'ambil')>Ambil di stand</label>
                    <label><input type="radio" name="metode_serah" value="kirim" @checked($metode === 'kirim')>Dikirim</label>
                </div>
                <label class="f only-ambil">Lokasi ambil
                    <select name="event_id" id="event_id">
                        @foreach ($event as $e)
                            <option value="{{ $e->id }}" @selected((string) old('event_id') === (string) $e->id)>{{ $e->nama }} ({{ $e->is_rutin ? 'setiap '.($F::HARI_LABEL[$e->hari_rutin] ?? '') : $F::tanggal($e->tanggal) }})</option>
                        @endforeach
                    </select>
                </label>
                <label class="f only-kirim">Alamat pengiriman<textarea name="alamat_pengiriman" id="alamat_pengiriman" placeholder="Jalan, nomor rumah, kelurahan, kecamatan">{{ old('alamat_pengiriman') }}</textarea></label>
            </fieldset>

            <fieldset>
                <legend>Hari (bisa lebih dari satu)</legend>
                <div class="seg">
                    @foreach ($F::HARI_LABEL as $kode => $label)
                        <label><input type="checkbox" name="hari[]" value="{{ $kode }}" @checked(in_array($kode, $hariDipilih))>{{ $label }}</label>
                    @endforeach
                </div>
                <p class="kecil muted only-ambil">Untuk ambil di stand, pilih hari yang sama dengan hari di lokasi ambil.</p>
            </fieldset>

            <fieldset>
                <legend>Periode</legend>
                <div class="grid2">
                    <label class="f">Mulai<input type="date" name="tanggal_mulai" id="tanggal_mulai" required min="{{ today()->toDateString() }}" value="{{ old('tanggal_mulai', today()->addDay()->toDateString()) }}"></label>
                    <label class="f">Berakhir<input type="date" name="tanggal_akhir" id="tanggal_akhir" required value="{{ old('tanggal_akhir', today()->addDays(35)->toDateString()) }}"></label>
                </div>
            </fieldset>

            <button class="btn pri lg" type="submit">Simpan langganan</button>
        </form>
    @endif
</div>
@endsection
