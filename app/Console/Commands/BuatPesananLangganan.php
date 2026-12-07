<?php

namespace App\Console\Commands;

use App\Models\Subscription;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;

class BuatPesananLangganan extends Command
{
    protected $signature = 'kaba:pesanan-langganan {--tanggal= : Tanggal serah (Y-m-d). Default: besok}';

    protected $description = 'Membuat pesanan otomatis dari langganan aktif (FR-11)';

    public function handle(): int
    {
        $tanggal = $this->option('tanggal') ? Carbon::parse($this->option('tanggal')) : today()->addDay();
        $n = Subscription::buatPesananUntuk($tanggal);
        $this->info("{$n} pesanan dibuat untuk {$tanggal->toDateString()}.");

        return self::SUCCESS;
    }
}
