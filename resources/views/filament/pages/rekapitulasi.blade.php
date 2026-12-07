@php
    $r = $this->rekap();
    $hijau = '#16714a';
    $karamel = '#d9962c';
    $kartu = 'padding:14px 16px;border-radius:12px;border:1px solid rgba(127,127,127,.25);';
    $th = 'text-align:left;padding:8px 10px;font-size:12px;text-transform:uppercase;letter-spacing:.04em;opacity:.7;border-bottom:1px solid rgba(127,127,127,.25);';
    $td = 'padding:8px 10px;border-bottom:1px solid rgba(127,127,127,.15);';
@endphp

<x-filament-panels::page>
    <x-filament::section>
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(170px,1fr));gap:12px;align-items:end;">
            <label style="display:grid;gap:6px;font-size:13px;font-weight:600;">Dari
                <x-filament::input.wrapper><x-filament::input type="date" wire:model.live="dari" /></x-filament::input.wrapper>
            </label>
            <label style="display:grid;gap:6px;font-size:13px;font-weight:600;">Sampai
                <x-filament::input.wrapper><x-filament::input type="date" wire:model.live="sampai" /></x-filament::input.wrapper>
            </label>
            <label style="display:grid;gap:6px;font-size:13px;font-weight:600;">Event
                <x-filament::input.wrapper>
                    <x-filament::input.select wire:model.live="eventId">
                        <option value="">Semua event</option>
                        @foreach ($this->daftarEvent() as $id => $nama)
                            <option value="{{ $id }}">{{ $nama }}</option>
                        @endforeach
                    </x-filament::input.select>
                </x-filament::input.wrapper>
            </label>
            <label style="display:grid;gap:6px;font-size:13px;font-weight:600;">Metode serah
                <x-filament::input.wrapper>
                    <x-filament::input.select wire:model.live="metode">
                        <option value="">Semua</option>
                        @foreach (\App\Support\Format::METODE as $kode => $label)
                            <option value="{{ $kode }}">{{ $label }}</option>
                        @endforeach
                    </x-filament::input.select>
                </x-filament::input.wrapper>
            </label>
            <div><x-filament::button wire:click="exportCsv" icon="heroicon-o-arrow-down-tray" color="gray">Ekspor CSV</x-filament::button></div>
        </div>
        <p style="font-size:12px;opacity:.65;margin-top:10px;">Dihitung dari pesanan berstatus Selesai.</p>
    </x-filament::section>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:12px;">
        <div style="{{ $kartu }}"><div style="font-size:13px;opacity:.7;">Total pesanan</div><div style="font-size:26px;font-weight:700;">{{ $r['jumlah'] }}</div></div>
        <div style="{{ $kartu }}"><div style="font-size:13px;opacity:.7;">Total pendapatan produk</div><div style="font-size:26px;font-weight:700;">{{ \App\Support\Format::rupiah($r['total']) }}</div></div>
        <div style="{{ $kartu }}"><div style="font-size:13px;opacity:.7;">Menu terlaris</div><div style="font-size:20px;font-weight:700;">{{ $r['terlaris'] ?? '–' }}</div><div style="font-size:12px;opacity:.7;">{{ $r['terlarisQty'] ? $r['terlarisQty'].' terjual' : '' }}</div></div>
        <div style="{{ $kartu }}"><div style="font-size:13px;opacity:.7;">Rata-rata per pesanan</div><div style="font-size:26px;font-weight:700;">{{ \App\Support\Format::rupiah($r['rata']) }}</div></div>
    </div>

    <x-filament::section heading="Pendapatan per tanggal serah">
        @if ($r['perTanggal']->isEmpty())
            <p style="opacity:.7;">Tidak ada data pada filter ini.</p>
        @else
            <div style="display:flex;align-items:flex-end;gap:8px;height:220px;padding-top:8px;overflow-x:auto;">
                @foreach ($r['perTanggal'] as $tgl => $nilai)
                    <div style="flex:1 0 42px;display:flex;flex-direction:column;align-items:center;justify-content:flex-end;height:100%;gap:6px;" title="{{ \App\Support\Format::tanggal($tgl) }}: {{ \App\Support\Format::rupiah($nilai) }}">
                        <div style="font-size:11px;opacity:.75;white-space:nowrap;">{{ number_format($nilai / 1000, 0, ',', '.') }} rb</div>
                        <div style="width:70%;max-width:44px;border-radius:6px 6px 0 0;background:{{ $hijau }};height:{{ max(2, round($nilai / $r['maxTanggal'] * 160)) }}px;"></div>
                        <div style="font-size:11px;opacity:.75;white-space:nowrap;">{{ \App\Support\Format::tanggal($tgl, 'j M') }}</div>
                    </div>
                @endforeach
            </div>
        @endif
    </x-filament::section>

    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(320px,1fr));gap:16px;align-items:start;">
        <x-filament::section heading="Rincian per menu">
            <table style="width:100%;border-collapse:collapse;font-size:14px;">
                <thead><tr><th style="{{ $th }}">Menu</th><th style="{{ $th }}text-align:right;">Terjual</th><th style="{{ $th }}text-align:right;">Pendapatan</th><th style="{{ $th }}"></th></tr></thead>
                <tbody>
                    @forelse ($r['perProduk'] as $nama => $x)
                        <tr>
                            <td style="{{ $td }}">{{ $nama }}</td>
                            <td style="{{ $td }}text-align:right;">{{ $x['qty'] }}</td>
                            <td style="{{ $td }}text-align:right;font-weight:600;white-space:nowrap;">{{ \App\Support\Format::rupiah($x['nilai']) }}</td>
                            <td style="{{ $td }}width:90px;"><div style="height:8px;border-radius:9px;background:rgba(127,127,127,.15);"><div style="height:8px;border-radius:9px;background:{{ $hijau }};width:{{ round($x['nilai'] / $r['maxProduk'] * 100) }}%;"></div></div></td>
                        </tr>
                    @empty
                        <tr><td colspan="4" style="{{ $td }}opacity:.7;">Tidak ada data.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </x-filament::section>

        <div style="display:grid;gap:16px;">
            <x-filament::section heading="Rincian per event">
                <table style="width:100%;border-collapse:collapse;font-size:14px;">
                    <thead><tr><th style="{{ $th }}">Event</th><th style="{{ $th }}text-align:right;">Pesanan</th><th style="{{ $th }}text-align:right;">Pendapatan</th></tr></thead>
                    <tbody>
                        @forelse ($r['perEvent'] as $nama => $x)
                            <tr>
                                <td style="{{ $td }}"><span style="display:inline-block;width:8px;height:8px;border-radius:9px;background:{{ $karamel }};margin-right:6px;"></span>{{ $nama }}</td>
                                <td style="{{ $td }}text-align:right;">{{ $x['jumlah'] }}</td>
                                <td style="{{ $td }}text-align:right;font-weight:600;white-space:nowrap;">{{ \App\Support\Format::rupiah($x['nilai']) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" style="{{ $td }}opacity:.7;">Tidak ada data.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </x-filament::section>

            <x-filament::section heading="Per metode serah">
                <table style="width:100%;border-collapse:collapse;font-size:14px;">
                    <tbody>
                        @foreach ($r['perMetode'] as $x)
                            <tr>
                                <td style="{{ $td }}">{{ $x['label'] }}</td>
                                <td style="{{ $td }}text-align:right;">{{ $x['jumlah'] }} pesanan</td>
                                <td style="{{ $td }}text-align:right;font-weight:600;white-space:nowrap;">{{ \App\Support\Format::rupiah($x['nilai']) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </x-filament::section>
        </div>
    </div>
</x-filament-panels::page>
