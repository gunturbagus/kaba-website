<?php

namespace App\Models;

use App\Support\Format;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'user_id', 'event_id', 'subscription_id', 'metode_serah', 'tanggal_serah',
        'alamat_pengiriman', 'catatan_pengiriman', 'total_produk', 'status', 'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_serah' => 'date',
            'total_produk' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function subscription(): BelongsTo
    {
        return $this->belongsTo(Subscription::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function nomor(): string
    {
        return '#'.str_pad((string) $this->id, 3, '0', STR_PAD_LEFT);
    }

    public function hitungTotal(): void
    {
        $this->total_produk = (int) $this->items()->get()->sum(fn (OrderItem $i) => $i->qty * $i->harga_satuan);
        $this->saveQuietly();
    }

    public function lokasiLabel(): string
    {
        return $this->metode_serah === 'kirim'
            ? (string) $this->alamat_pengiriman
            : (string) ($this->event?->lokasi ?? '-');
    }

    public function ringkasanItem(): string
    {
        return $this->items->map(fn (OrderItem $i) => ($i->product?->nama ?? '?').($i->varian ? " ({$i->varian})" : '').' ×'.$i->qty)->implode(', ');
    }

    public function metodeLabel(): string
    {
        return Format::METODE[$this->metode_serah] ?? $this->metode_serah;
    }
}
