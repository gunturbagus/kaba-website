<div class="tl">
    @foreach ($sejarah as $h)
        <div class="it">
            <div class="yr">{{ $h->tahun }}</div>
            <div><b>{{ $h->judul }}</b><div class="small muted">{{ $h->deskripsi }}</div></div>
        </div>
    @endforeach
</div>
