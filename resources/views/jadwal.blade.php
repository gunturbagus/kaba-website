@extends('layouts.kaba')
@section('title', 'Jadwal & Lokasi')

@php $peta = fn ($lokasi) => 'https://www.google.com/maps/search/?api=1&query='.rawurlencode($lokasi); @endphp

@section('content')
<div class="wrap">
    <section class="blk stack" style="gap:24px">
        <div>
            <div class="eyebrow">Jadwal &amp; lokasi stand</div>
            <h1>Temui kami di sini</h1>
            <p class="muted" style="margin-top:8px;max-width:60ch">Lokasi stand bisa berubah mengikuti event. Pesan dulu dari website, lalu pilih event dan tanggal saat checkout.</p>
        </div>

        @foreach ($rutin as $e)
            <div class="card stack" style="gap:6px;border-color:var(--brand)">
                <span class="chip g" style="width:max-content">Jadwal rutin</span>
                <h2>Setiap {{ \App\Support\Format::HARI_LABEL[$e->hari_rutin] ?? '' }}, {{ $e->jamLabel() }}</h2>
                <div>{{ $e->lokasi }}</div>
                <div class="small muted">Berikutnya: {{ $e->tanggalBerikutnya(4)->map(fn ($d) => \App\Support\Format::tanggal($d, 'j M'))->implode(' · ') }}</div>
                <div class="row" style="margin-top:6px">
                    <a class="btn sm" href="{{ $peta($e->lokasi) }}" target="_blank" rel="noopener">Buka di Google Maps</a>
                    <a class="btn sm pri" href="{{ route('keranjang.index', ['event' => $e->id]) }}">Pesan untuk jadwal ini</a>
                </div>
            </div>
        @endforeach

        <div class="stack">
            <h2>Event mendatang</h2>
            @if ($mendatang->isEmpty())
                <div class="card empty">Belum ada event lain yang dijadwalkan.</div>
            @else
                <div class="tbl"><table>
                    <thead><tr><th>Tanggal</th><th>Event</th><th>Lokasi</th><th>Jam</th><th></th></tr></thead>
                    <tbody>
                    @foreach ($mendatang as $e)
                        <tr>
                            <td class="tnum">{{ \App\Support\Format::tanggal($e->tanggal) }}</td>
                            <td><b>{{ $e->nama }}</b><div class="small muted">{{ $e->keterangan }}</div></td>
                            <td>{{ $e->lokasi }}<div><a class="small" href="{{ $peta($e->lokasi) }}" target="_blank" rel="noopener">Peta</a></div></td>
                            <td class="num">{{ $e->jamLabel() }}</td>
                            <td><a class="btn sm" href="{{ route('keranjang.index', ['event' => $e->id]) }}">Pesan</a></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table></div>
            @endif
        </div>

        @if ($lewat->isNotEmpty())
            <div class="stack">
                <h3>Event yang sudah lewat</h3>
                <div class="tbl"><table><tbody>
                    @foreach ($lewat as $e)
                        <tr><td class="tnum muted">{{ \App\Support\Format::tanggal($e->tanggal) }}</td><td>{{ $e->nama }}</td><td class="muted">{{ $e->lokasi }}</td></tr>
                    @endforeach
                </tbody></table></div>
            </div>
        @endif
    </section>
</div>
@endsection
