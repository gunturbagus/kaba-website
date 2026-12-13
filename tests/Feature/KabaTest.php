<?php

namespace Tests\Feature;

use App\Filament\Pages\PesananStand;
use App\Filament\Resources\Orders\Pages\CreateOrder;
use App\Filament\Widgets\RingkasanFeedbackAi;
use App\Models\Product;
use App\Models\User;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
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

    public function test_admin_mencatat_pembeli_tanpa_akun(): void
    {
        $this->actingAs(User::where('role', 'admin')->first());
        $produk = Product::aktif()->first();

        Livewire::test(PesananStand::class)
            ->call('tambah', $produk->id)
            ->call('simpanManual')
            ->assertHasErrors('pelangganId')
            ->set('namaBaru', 'Bu Ani')
            ->call('simpanManual')
            ->assertHasNoErrors();

        $pembeli = User::where('name', 'Bu Ani')->sole();
        $this->assertSame(1, $pembeli->orders()->count());
        $this->assertSame($pembeli->id, User::catatPelanggan(' bu ani ')->id);

        Livewire::test(CreateOrder::class)
            ->callAction(TestAction::make('createOption')->schemaComponent('user_id'), ['name' => 'Pak Dedi'])
            ->assertHasNoActionErrors()
            ->assertSchemaStateSet(['user_id' => User::where('name', 'Pak Dedi')->value('id')]);
    }

    public function test_ringkasan_ai_memanggil_gemini(): void
    {
        config(['kaba.ai.provider' => 'gemini', 'kaba.ai.gemini_key' => 'kunci-tes']);
        Http::fake(['generativelanguage.googleapis.com/*' => Http::response(['candidates' => [['content' => ['parts' => [['text' => 'Hal yang disukai:'], ['text' => ' puding']]]]]])]);
        $this->actingAs(User::where('role', 'admin')->first());

        Livewire::test(RingkasanFeedbackAi::class)
            ->call('ringkas')
            ->assertSet('error', null)
            ->assertSet('hasil', 'Hal yang disukai: puding');

        Http::assertSent(fn ($r) => str_contains($r->url(), 'models/'.config('kaba.ai.gemini_model').':generateContent')
            && $r->hasHeader('x-goog-api-key', 'kunci-tes'));
    }

    public function test_cron_butuh_rahasia(): void
    {
        config(['kaba.cron_secret' => 'rahasia-tes']);

        $this->get('/cron/pesanan-langganan')->assertUnauthorized();
        $this->withToken('salah')->get('/cron/pesanan-langganan')->assertUnauthorized();
        $this->withToken('rahasia-tes')->get('/cron/pesanan-langganan')->assertOk();
    }
}
