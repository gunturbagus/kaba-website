<a class="kartu" href="{{ route('menu.show', $p) }}" style="--i:{{ $i ?? 0 }}">
    <span class="im">
        @if ($p->fotoUtamaUrl())<img src="{{ $p->fotoUtamaUrl() }}" alt="{{ $p->nama }}" loading="lazy">@endif
        <span class="lencana-baris">
            <span class="lencana">{{ $p->kategori }}</span>
            <span class="lencana {{ $p->jenis === 'kerjasama' ? 'biru' : 'karamel' }}">{{ $p->jenis === 'kerjasama' ? 'Kerjasama' : 'Rumahan' }}</span>
        </span>
    </span>
    <span class="bd">
        <strong class="nama">{{ $p->nama }}</strong>
        <span class="desk">{{ \Illuminate\Support\Str::limit($p->deskripsi, 78) }}</span>
        <span class="bawah">
            <span class="harga">{{ \App\Support\Format::rupiah($p->harga) }}</span>
            <span class="kecil muted">{{ $p->is_dikirim ? 'Bisa diambil atau dikirim' : 'Ambil di stand saja' }}</span>
        </span>
    </span>
</a>
