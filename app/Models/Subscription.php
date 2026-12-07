<?php

namespace App\Models;

use App\Support\Format;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class Subscription extends Model
{
    protected $fillable = ['user_id', 'event_id', 'metode_serah', 'alamat_pengiriman', 'hari', 'tanggal_mulai', 'tanggal_akhir', 'status'];

    protected function casts(): array
    {
        return [
            'tanggal_mulai' => 'date',
            'tanggal_akhir' => 'date',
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

    public function items(): HasMany
    {
        return $this->hasMany(SubscriptionItem::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function ringkasanItem(): string
    {
        return $this->items->map(fn ($i) => ($i->product?->nama ?? '?').' ×'.$i->qty)->implode(', ');
    }

    /**
     * FR-11: buat pesanan otomatis dari langganan aktif untuk tanggal tertentu.
     * Dipanggil penjadwal harian (untuk besok) atau manual dari panel admin.
     */
    public static function buatPesananUntuk(Carbon $tanggal): int
    {
        $hari = Format::hariDari($tanggal);
        $dibuat = 0;

        static::with('items.product')
            ->where('status', 'aktif')
            ->where('hari', $hari)
            ->whereDate('tanggal_mulai', '<=', $tanggal)
            ->whereDate('tanggal_akhir', '>=', $tanggal)
            ->get()
            ->each(function (Subscription $s) use ($tanggal, &$dibuat) {
                if ($s->orders()->whereDate('tanggal_serah', $tanggal)->exists()) {
                    return; // sudah pernah dibuat
                }

                DB::transaction(function () use ($s, $tanggal) {
                    $order = Order::create([
                        'user_id' => $s->user_id,
                        'event_id' => $s->metode_serah === 'ambil' ? $s->event_id : null,
                        'subscription_id' => $s->id,
                        'metode_serah' => $s->metode_serah,
                        'tanggal_serah' => $tanggal->toDateString(),
                        'alamat_pengiriman' => $s->alamat_pengiriman,
                        'status' => 'menunggu',
                        'catatan' => 'Dibuat otomatis dari langganan',
                    ]);
                    foreach ($s->items as $item) {
                        $order->items()->create([
                            'product_id' => $item->product_id,
                            'qty' => $item->qty,
                            'harga_satuan' => $item->product->harga,
                        ]);
                    }
                    $order->hitungTotal();
                });
                $dibuat++;
            });

        return $dibuat;
    }
}
