@extends('layouts.kaba')
@section('title', 'Langganan')

@php
    $F = \App\Support\Format::class;
    $metode = old('metode_serah', 'ambil');
    $hariDipilih = old('hari', ['minggu']);
@endphp

@section('content')
<div class="wrap">
    <section class="blk stack" style="gap:20px">
        <div class="stack" style="max-width:680px">
            <div class="eyebrow">Langganan</div>
            <h1>Pesan rutin tanpa mengulang dari awal</h1>
            <p class="muted">Pilih menu, hari, dan cara terima sekali saja. Contoh: puding karamel 2 cup setiap Minggu, diambil di Tugu Pahlawan. Pesanan dibuat otomatis sehari sebelumnya.</p>
        </div>

        @if (! $user || $user->role !== 'pelanggan')
            <div class="card row between">
                <span>{{ $user ? 'Akun admin melihat daftar langganan di panel admin.' : 'Masuk sebagai pelanggan untuk membuat langganan.' }}</span>
                @if ($user)<a class="btn" href="{{ url('/admin') }}">Panel admin</a>@else<a class="btn pri" href="{{ route('login') }}">Masuk</a>@endif
            </div>
        @else
            <div class="stack">
                <h2>Langganan saya</h2>
                @if ($langganan->isEmpty())
                    <div class="card empty">Belum ada langganan.</div>
                @else
                    <div class="tbl"><table>
                        <thead><tr><th>Menu</th><th>Hari</th><th>Metode</th><th>Lokasi / alamat</th><th>Periode</th><th>Status</th><th>Aksi</th></tr></thead>
                        <tbody>
                        @foreach ($langganan as $s)
                            <tr>
                                <td>{{ $s->ringkasanItem() }}</td>
                                <td>{{ $F::HARI_LABEL[$s->hari] ?? $s->hari }}</td>
                                <td>{{ $s->metode_serah === 'ambil' ? 'Ambil' : 'Kirim' }}</td>
                                <td>{{ $s->metode_serah === 'ambil' ? $s->event?->lokasi : $s->alamat_pengiriman }}</td>
                                <td class="num" style="white-space:nowrap">{{ $F::tanggal($s->tanggal_mulai, 'j M') }} – {{ $F::tanggal($s->tanggal_akhir, 'j M Y') }}</td>
                                <td><span class="chip {{ ['aktif' => 'g', 'dijeda' => 'a', 'dibatalkan' => 'r'][$s->status] ?? '' }}">{{ $F::STATUS_LANGGANAN[$s->status] ?? $s->status }}</span></td>
                                <td style="white-space:nowrap">
                                    @if ($s->status === 'aktif')
                                        <form class="inline" method="POST" action="{{ route('langganan.status', $s) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="dijeda"><button class="btn sm" type="submit">Jeda</button></form>
                                    @elseif ($s->status === 'dijeda')
                                        <form class="inline" method="POST" action="{{ route('langganan.status', $s) }}">@csrf @method('PATCH')<input type="hidden" name="status" value="aktif"><button class="btn sm" type="submit">Lanjutkan</button></form>
                                    @endif
                                    @if (in_array($s->status, ['aktif', 'dijeda']))
                                        <form class="inline" method="POST" action="{{ route('langganan.status', $s) }}" onsubmit="return confirm('Batalkan langganan ini? Pesanan otomatis berikutnya tidak akan dibuat.')">@csrf @method('PATCH')<input type="hidden" name="status" value="dibatalkan"><button class="btn sm ghost danger" type="submit">Batalkan</button></form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table></div>
                @endif
            </div>

            <form class="card stack" method="POST" action="{{ route('langganan.store') }}" data-metode="{{ $metode }}">
                @csrf
                <h2>Buat langganan baru</h2>
                <div class="stack" style="gap:8px">
                    <b class="small">Menu &amp; jumlah per kali pesan</b>
                    @foreach ($produk as $p)
                        <div class="row between" style="border:1px solid var(--line);border-radius:10px;padding:8px 12px">
                            <span>{{ $p->nama }} <span class="muted small">{{ $F::rupiah($p->harga) }}{{ $p->is_dikirim ? '' : ' · ambil saja' }}</span></span>
                            <input type="number" min="0" max="50" name="qty[{{ $p->id }}]" id="qty_{{ $p->id }}" value="{{ old('qty.'.$p->id, 0) }}" style="width:80px" aria-label="Jumlah {{ $p->nama }}">
                        </div>
                    @endforeach
                </div>

                <fieldset style="border:0;padding:0;margin:0" class="stack">
                    <legend class="small" style="font-weight:700;margin-bottom:8px">Hari (bisa lebih dari satu)</legend>
                    <div class="seg">
                        @foreach ($F::HARI_LABEL as $kode => $label)
                            <label><input type="checkbox" name="hari[]" value="{{ $kode }}" @checked(in_array($kode, $hariDipilih))>{{ \Illuminate\Support\Str::substr($label, 0, 3) }}</label>
                        @endforeach
                    </div>
                </fieldset>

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
                <label class="f only-kirim">Alamat pengiriman<textarea name="alamat_pengiriman" id="alamat_pengiriman">{{ old('alamat_pengiriman') }}</textarea></label>
                <div class="grid2">
                    <label class="f">Mulai<input type="date" name="tanggal_mulai" id="tanggal_mulai" required min="{{ today()->toDateString() }}" value="{{ old('tanggal_mulai', today()->addDay()->toDateString()) }}"></label>
                    <label class="f">Berakhir<input type="date" name="tanggal_akhir" id="tanggal_akhir" required value="{{ old('tanggal_akhir', today()->addDays(35)->toDateString()) }}"></label>
                </div>
                <div><button class="btn pri" type="submit">Simpan langganan</button></div>
            </form>
        @endif
    </section>
</div>
@endsection
