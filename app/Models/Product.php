<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    protected $fillable = ['nama', 'deskripsi', 'harga', 'kategori', 'jenis', 'varian', 'is_active', 'is_dikirim'];

    protected function casts(): array
    {
        return [
            'harga' => 'integer',
            'is_active' => 'boolean',
            'is_dikirim' => 'boolean',
        ];
    }

    public function photos(): HasMany
    {
        return $this->hasMany(ProductPhoto::class)->orderBy('urutan');
    }

    public function feedbacks(): HasMany
    {
        return $this->hasMany(Feedback::class);
    }

    public function scopeAktif(Builder $q): Builder
    {
        return $q->where('is_active', true);
    }

    public function fotoUtamaPath(): ?string
    {
        return $this->photos->sortByDesc('is_utama')->first()?->foto_url;
    }

    public function fotoUtamaUrl(): ?string
    {
        $p = $this->fotoUtamaPath();

        return $p ? Storage::disk('public')->url($p) : null;
    }

    /** @return array<int, string> */
    public function daftarVarian(): array
    {
        return array_values(array_filter(array_map('trim', explode(',', (string) $this->varian))));
    }
}
