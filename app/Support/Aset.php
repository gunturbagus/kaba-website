<?php

namespace App\Support;

/**
 * Alamat file di public/ beserta versi dari isinya (?v=...).
 * Browser boleh menyimpan file bervesi selama setahun (lihat docker/Caddyfile):
 * begitu isi file berubah, versinya ikut berubah sehingga browser mengambil file baru.
 */
class Aset
{
    /** @var array<string, string> */
    private static array $versi = [];

    public static function url(string $path): string
    {
        $path = ltrim($path, '/');
        $versi = self::$versi[$path] ??= self::hitungVersi($path);

        return asset($path).($versi === '' ? '' : '?v='.$versi);
    }

    private static function hitungVersi(string $path): string
    {
        $file = public_path($path);

        return is_file($file) ? substr(hash_file('xxh128', $file), 0, 12) : '';
    }
}
