<?php

namespace App\Support;

use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;

class Format
{
    /** Index sesuai Carbon::dayOfWeek (0 = Minggu). */
    public const HARI = ['minggu', 'senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu'];

    public const HARI_LABEL = [
        'senin' => 'Senin', 'selasa' => 'Selasa', 'rabu' => 'Rabu', 'kamis' => 'Kamis',
        'jumat' => 'Jumat', 'sabtu' => 'Sabtu', 'minggu' => 'Minggu',
    ];

    public const STATUS_PESANAN = [
        'menunggu' => 'Menunggu', 'dikonfirmasi' => 'Dikonfirmasi',
        'selesai' => 'Selesai', 'dibatalkan' => 'Dibatalkan',
    ];

    public const STATUS_LANGGANAN = [
        'aktif' => 'Aktif', 'dijeda' => 'Dijeda', 'dibatalkan' => 'Dibatalkan', 'selesai' => 'Selesai',
    ];

    public const METODE = ['ambil' => 'Ambil di stand', 'kirim' => 'Dikirim'];

    public static function rupiah(int|float|null $n): string
    {
        return 'Rp '.number_format((float) $n, 0, ',', '.');
    }

    public static function tanggal(CarbonInterface|string|null $d, string $format = 'D, j M Y'): string
    {
        if (! $d) {
            return '-';
        }

        return Carbon::parse($d)->locale('id')->translatedFormat($format);
    }

    public static function hariDari(CarbonInterface $d): string
    {
        return self::HARI[$d->dayOfWeek];
    }

    public static function jam(?string $t): string
    {
        return $t ? str_replace(':', '.', substr($t, 0, 5)) : '';
    }

    /** Nomor WA ke format wa.me (62...). */
    public static function waLink(?string $no, ?string $teks = null): string
    {
        $digit = preg_replace('/\D/', '', (string) $no);
        if (str_starts_with($digit, '0')) {
            $digit = '62'.substr($digit, 1);
        }

        return 'https://wa.me/'.$digit.($teks ? '?text='.rawurlencode($teks) : '');
    }
}
