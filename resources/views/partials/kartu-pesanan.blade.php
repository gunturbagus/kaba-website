<li style="--i:{{ $i }}">
    <a class="rw-kartu" href="{{ route('riwayat.show', $o) }}">
        <span class="kal"><b>{{ $o->tanggal_serah->day }}</b><span>{{ \App\Support\Format::tanggal($o->tanggal_serah, 'M') }}</span></span>
        <span class="isi">
            <span class="atas">
                <strong>Pesanan {{ $o->nomor() }}</strong>
                <span class="chip g">{{ $o->metode_serah === 'ambil' ? 'Ambil di stand' : 'Dikirim' }}</span>
                @if ($o->subscription_id)<span class="chip k">Langganan</span>@endif
            </span>
            <span class="menu">{{ $o->ringkasanItem() }}</span>
            <span class="kecil muted">{{ $o->lokasiLabel() }}</span>
        </span>
        <span class="kanan"><span class="harga">{{ \App\Support\Format::rupiah($o->total_produk) }}</span><span class="lihat">Lihat detail</span></span>
    </a>
</li>
