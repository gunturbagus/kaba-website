<?php

namespace App\Models;

use App\Support\Format;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class Event extends Model
{
    protected $fillable = ['nama', 'lokasi', 'tanggal', 'jam_mulai', 'jam_selesai', 'is_rutin', 'hari_rutin', 'keterangan'];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'is_rutin' => 'boolean',
        ];
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }

    public function jamLabel(): string
    {
        return Format::jam($this->jam_mulai).'–'.Format::jam($this->jam_selesai);
    }

    /** Tanggal-tanggal berikutnya untuk event rutin. */
    public function tanggalBerikutnya(int $n = 4, ?Carbon $dari = null): Collection
    {
        $d = ($dari ?? today())->copy();
        $hasil = collect();
        for ($i = 0; $i < 60 && $hasil->count() < $n; $i++) {
            if (Format::hariDari($d) === $this->hari_rutin) {
                $hasil->push($d->copy());
            }
            $d->addDay();
        }

        return $hasil;
    }

    /**
     * Semua kesempatan "ambil di stand" yang akan datang.
     *
     * @return Collection<int, array{event: Event, tanggal: Carbon}>
     */
    public static function slotAmbil(int $perRutin = 6): Collection
    {
        $hasil = collect();
        foreach (static::all() as $e) {
            if ($e->is_rutin) {
                foreach ($e->tanggalBerikutnya($perRutin) as $t) {
                    $hasil->push(['event' => $e, 'tanggal' => $t]);
                }
            } elseif ($e->tanggal && $e->tanggal->gte(today())) {
                $hasil->push(['event' => $e, 'tanggal' => $e->tanggal->copy()]);
            }
        }

        return $hasil->sortBy(fn ($s) => $s['tanggal']->timestamp)->values();
    }
}
