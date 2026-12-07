<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    protected $fillable = ['order_id', 'product_id', 'qty', 'harga_satuan', 'varian'];

    protected function casts(): array
    {
        return ['qty' => 'integer', 'harga_satuan' => 'integer'];
    }

    protected static function booted(): void
    {
        // total_produk pada pesanan selalu dihitung ulang saat item berubah
        static::saved(fn (OrderItem $i) => $i->order?->hitungTotal());
        static::deleted(fn (OrderItem $i) => $i->order?->hitungTotal());
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
