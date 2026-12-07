<div class="card stack" style="gap:8px">
    <span class="stars" aria-label="{{ $f->rating }} dari 5">{{ str_repeat('★', $f->rating) }}{{ str_repeat('☆', 5 - $f->rating) }}</span>
    <p>{{ $f->komentar }}</p>
    <div class="small muted">{{ \Illuminate\Support\Str::before($f->user?->name ?? 'Pelanggan', ' ') }} · {{ $f->product?->nama ?? 'Pelayanan umum' }}</div>
</div>
