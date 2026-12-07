<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessProfile extends Model
{
    protected $table = 'business_profile';

    protected $fillable = ['nama_usaha', 'tagline', 'deskripsi', 'keunggulan', 'pemilik', 'alamat', 'kontak_wa', 'nib', 'skala'];

    public static function utama(): self
    {
        return static::query()->firstOrNew([], ['nama_usaha' => 'KABA Food & Beverage']);
    }

    /** @return array<int, string> */
    public function daftarKeunggulan(): array
    {
        return array_values(array_filter(array_map('trim', explode("\n", (string) $this->keunggulan))));
    }
}
