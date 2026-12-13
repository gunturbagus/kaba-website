@php
    $F = \App\Support\Format::class;
    $pesanan = $this->pesanan();
    $dipesan = $this->dipesan();
    $jumlah = $this->jumlahMode();
    $slotAktif = $this->slotAktif();
    $draft = $this->draftBaris();
@endphp

<x-filament-panels::page>
<div class="kb-stand">
    <section class="kb-kiri">
        <label class="kb-cari">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.5-3.5"/></svg>
            <input type="search" wire:model.live.debounce.400ms="cari" placeholder="Cari menu atau nama pelanggan" aria-label="Cari menu atau nama pelanggan">
        </label>

        <div class="kb-chips">
            <span class="kb-muted kb-bold">Event:</span>
            @forelse ($this->daftarSlot() as $s)
                <button type="button" wire:click="pilihSlot(@js($s['kunci']))" @class(['kb-chip', 'kb-chip-on' => $this->mode === 'ambil' && $this->slot === $s['kunci']])>{{ $s['label'] }}</button>
            @empty
                <span class="kb-muted">Belum ada event yang akan datang. Tambahkan di menu Event &amp; Lokasi.</span>
            @endforelse
        </div>

        <div class="kb-kategori">
            @foreach ($this->kategoriKartu() as $k)
                <button type="button" wire:click="pilihKategori(@js($k['nama']))" @class(['kb-kat', 'kb-kat-on' => $this->kategori === $k['nama']]) aria-pressed="{{ $this->kategori === $k['nama'] ? 'true' : 'false' }}">
                    <span @class(['kb-pill', 'kb-pill-warn' => $k['peringatan']])>{{ $k['label'] }}</span>
                    <span>
                        <span class="kb-kat-nama">{{ $k['nama'] }}</span>
                        <span class="kb-kat-info">{{ $k['menu'] }} menu · {{ $k['dipesan'] }} dipesan</span>
                    </span>
                </button>
            @endforeach
        </div>

        <div class="kb-produk">
            @forelse ($this->produk() as $p)
                <div class="kb-menu">
                    @if (($dipesan[$p->id] ?? 0) > 0)
                        <span class="kb-angka" title="Jumlah dipesan">{{ $dipesan[$p->id] }}</span>
                    @endif
                    @if ($p->fotoUtamaUrl())
                        <img src="{{ $p->fotoUtamaUrl() }}" alt="{{ $p->nama }}">
                    @else
                        <div class="kb-foto-kosong">Belum ada foto</div>
                    @endif
                    <div class="kb-menu-bawah">
                        <div>
                            <div class="kb-bold">{{ $p->nama }}</div>
                            <div class="kb-muted">{{ $F::rupiah($p->harga) }}@if ($p->daftarVarian()) · {{ count($p->daftarVarian()) }} rasa @endif</div>
                        </div>
                        <button type="button" wire:click="tambah({{ $p->id }})" @class(['kb-plus', 'kb-plus-on' => isset($draft[$p->id])]) aria-label="Tambah {{ $p->nama }} ke pesanan manual">+</button>
                    </div>
                </div>
            @empty
                <div class="kb-muted">Tidak ada menu yang cocok.</div>
            @endforelse
        </div>
    </section>

    <aside class="kb-panel">
        <div class="kb-panel-judul">
            <div>
                <div class="kb-h">Pesanan masuk</div>
                <div class="kb-muted">
                    @if ($this->mode === 'kirim')
                        Dikirim · mulai hari ini
                    @elseif ($slotAktif)
                        {{ $F::tanggal($slotAktif['tanggal'], 'l, j M') }} · {{ $slotAktif['event']->jamLabel() }}
                    @endif
                </div>
            </div>
        </div>

        <div class="kb-toggle">
            <button type="button" wire:click="pilihMode('ambil')" @class(['kb-toggle-on' => $this->mode === 'ambil'])>Ambil di stand ({{ $jumlah['ambil'] }})</button>
            <button type="button" wire:click="pilihMode('kirim')" @class(['kb-toggle-on' => $this->mode === 'kirim'])>Dikirim ({{ $jumlah['kirim'] }})</button>
        </div>

        @forelse ($pesanan as $o)
            <div @class(['kb-order', 'kb-order-selesai' => $o->status !== 'menunggu'])>
                <div class="kb-baris">
                    <span class="kb-bold">{{ $o->nomor() }} · {{ $o->user?->name }}</span>
                    <span @class(['kb-status', 'kb-status-'.$o->status])>{{ $F::STATUS_PESANAN[$o->status] ?? $o->status }}</span>
                </div>
                <div>{{ $o->ringkasanItem() }}</div>
                @if ($this->mode === 'kirim')
                    <div class="kb-muted kb-kecil">{{ $F::tanggal($o->tanggal_serah, 'D, j M') }} · {{ $o->alamat_pengiriman }}</div>
                @endif
                @if ($o->subscription_id)
                    <div class="kb-muted kb-kecil">Otomatis dari langganan</div>
                @elseif ($o->catatan)
                    <div class="kb-muted kb-kecil">Catatan: {{ $o->catatan }}</div>
                @endif
                <div class="kb-baris">
                    <span class="kb-bold">{{ $F::rupiah($o->total_produk) }}</span>
                    <span class="kb-aksi">
                        @if ($this->mode === 'kirim' && $o->user?->no_wa)
                            <a class="kb-btn-garis" href="{{ $F::waLink($o->user->no_wa, 'Halo '.$o->user->name.', terkait pesanan KABA '.$o->nomor().'.') }}" target="_blank" rel="noopener">WhatsApp</a>
                        @endif
                        @if ($o->status === 'menunggu')
                            <button type="button" class="kb-btn" wire:click="ubahStatus({{ $o->id }}, 'dikonfirmasi')">Konfirmasi</button>
                        @elseif ($o->status === 'dikonfirmasi')
                            <button type="button" class="kb-btn-garis" wire:click="ubahStatus({{ $o->id }}, 'selesai')">Tandai selesai</button>
                        @endif
                    </span>
                </div>
            </div>
        @empty
            <div class="kb-muted">Belum ada pesanan di sini.</div>
        @endforelse

        @if ($pesanan->isNotEmpty())
            <div class="kb-ringkas">
                <span class="kb-bold">{{ $this->mode === 'kirim' ? 'Siapkan untuk dikirim' : 'Siapkan untuk stand' }}</span>
                <span>{{ collect($dipesan)->map(fn ($q, $id) => (\App\Models\Product::find($id)?->nama ?? '?').' ×'.$q)->implode(' · ') }}</span>
                <span class="kb-baris"><span class="kb-muted">Total produk</span><span class="kb-bold">{{ $F::rupiah($this->totalProduk()) }}</span></span>
            </div>
        @endif

        @if ($draft->isNotEmpty())
            <div class="kb-draft">
                <span class="kb-bold">Pesanan manual</span>
                @foreach ($draft as $d)
                    <div class="kb-baris">
                        <span>{{ $d['produk']->nama }}</span>
                        <span class="kb-qty">
                            <button type="button" wire:click="kurangi({{ $d['id'] }})" aria-label="Kurangi">−</button>
                            <span>{{ $d['qty'] }}</span>
                            <button type="button" wire:click="tambah({{ $d['id'] }})" aria-label="Tambah">+</button>
                        </span>
                    </div>
                @endforeach
                <label class="kb-field">Pelanggan
                    <select wire:model="pelangganId">
                        <option value="">Pilih pelanggan…</option>
                        @foreach ($this->daftarPelanggan() as $id => $nama)
                            <option value="{{ $id }}">{{ $nama }}</option>
                        @endforeach
                    </select>
                </label>
                @error('pelangganId')<span class="kb-error">{{ $message }}</span>@enderror
                <label class="kb-field">Atau nama pembeli baru<input type="text" wire:model="namaBaru" maxlength="255"></label>
                <label class="kb-field">Nomor WhatsApp pembeli baru (opsional)<input type="tel" wire:model="waBaru" maxlength="20"></label>
                @error('waBaru')<span class="kb-error">{{ $message }}</span>@enderror
                @if ($this->mode === 'kirim')
                    <label class="kb-field">Alamat pengiriman<textarea wire:model="alamat" rows="2"></textarea></label>
                    @error('alamat')<span class="kb-error">{{ $message }}</span>@enderror
                @endif
                <span class="kb-muted kb-kecil">
                    {{ $this->mode === 'kirim' ? 'Dikirim besok.' : ($slotAktif ? 'Diambil '.$F::tanggal($slotAktif['tanggal'], 'D, j M').' di '.$slotAktif['event']->nama.'.' : '') }}
                    Pesanan langsung berstatus Dikonfirmasi.
                </span>
                <div class="kb-aksi">
                    <button type="button" class="kb-btn-garis" wire:click="batalDraft">Batal</button>
                    <button type="button" class="kb-btn" wire:click="simpanManual">Simpan pesanan</button>
                </div>
            </div>
        @endif
    </aside>
</div>
</x-filament-panels::page>
