<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class KabaTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    /** Dipanggil sebelum seeding, agar foto contoh tidak ditulis ke disk asli. */
    protected function beforeRefreshingDatabase(): void
    {
        Storage::fake('public');
    }

    public function test_halaman_publik_dan_pencarian(): void
    {
        foreach (['/', '/tentang', '/menu', '/jadwal', '/langganan', '/feedback', '/masuk', '/daftar'] as $url) {
            $this->get($url)->assertOk();
        }
        $this->get('/menu?q=PUDING')->assertOk()->assertSee('Puding Karamel');
    }

    public function test_halaman_pelanggan(): void
    {
        $pelanggan = User::where('role', 'pelanggan')->first();

        foreach (['/keranjang', '/riwayat'] as $url) {
            $this->actingAs($pelanggan)->get($url)->assertOk();
        }
        $this->actingAs($pelanggan)->get('/admin')->assertForbidden();
    }

    public function test_halaman_admin(): void
    {
        $admin = User::where('role', 'admin')->first();

        foreach (['', '/pesanan-stand', '/rekapitulasi', '/orders', '/products', '/subscriptions', '/events', '/feedbacks/feedback'] as $url) {
            $this->actingAs($admin)->get('/admin'.$url)->assertOk();
        }
    }

    public function test_cron_butuh_rahasia(): void
    {
        config(['kaba.cron_secret' => 'rahasia-tes']);

        $this->get('/cron/pesanan-langganan')->assertUnauthorized();
        $this->withToken('salah')->get('/cron/pesanan-langganan')->assertUnauthorized();
        $this->withToken('rahasia-tes')->get('/cron/pesanan-langganan')->assertOk();
    }
}
