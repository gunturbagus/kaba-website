<x-filament-widgets::widget>
    <x-filament::section icon="heroicon-o-sparkles" heading="Ringkasan feedback dengan AI" description="AI merangkum feedback pelanggan menjadi hal yang disukai, keluhan utama, dan saran tindakan.">
        <div style="display: grid; gap: 14px;">
            @if ($this->error)
                <div style="padding: 10px 14px; border-radius: 8px; background: rgba(220, 38, 38, .08); color: #b91c1c; font-size: 14px;">
                    {{ $this->error }}
                </div>
            @endif

            @if ($this->hasil)
                <div style="white-space: pre-line; line-height: 1.65; font-size: 14px;">{{ $this->hasil }}</div>
                <div style="font-size: 12px; opacity: .65;">Dibuat {{ $this->waktu }} dari {{ $this->jumlah }} feedback terbaru. Hasil AI bisa keliru, cek kembali dengan daftar feedback.</div>
            @else
                <p style="font-size: 14px; opacity: .75;">Belum ada ringkasan. Klik tombol di bawah untuk membuatnya.</p>
            @endif

            <div>
                <x-filament::button wire:click="ringkas" wire:loading.attr="disabled" wire:target="ringkas" icon="heroicon-o-sparkles">
                    <span wire:loading.remove wire:target="ringkas">{{ $this->hasil ? 'Ringkas ulang' : 'Ringkas dengan AI' }}</span>
                    <span wire:loading wire:target="ringkas">Sedang meringkas…</span>
                </x-filament::button>
            </div>
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
