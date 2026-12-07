<a class="pcard" href="{{ route('menu.show', $p) }}">
    <div class="im">@if ($p->fotoUtamaUrl())<img src="{{ $p->fotoUtamaUrl() }}" alt="{{ $p->nama }}" loading="lazy">@endif</div>
    <div class="bd">
        <div class="row" style="gap:6px">
            <span class="chip">{{ $p->kategori }}</span>
            @if ($p->jenis === 'kerjasama')<span class="chip b">Kerjasama</span>@else<span class="chip k">Rumahan</span>@endif
        </div>
        <h3>{{ $p->nama }}</h3>
        <div class="pr">{{ \App\Support\Format::rupiah($p->harga) }}</div>
        <div class="small muted">{{ $p->is_dikirim ? 'Bisa diambil atau dikirim' : 'Ambil di stand saja' }}</div>
    </div>
</a>
