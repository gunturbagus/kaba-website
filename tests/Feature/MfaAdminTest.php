<?php

namespace Tests\Feature;

use App\Models\User;
use Filament\Auth\MultiFactor\App\AppAuthentication;
use Filament\Auth\Pages\Login;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

/** Verifikasi dua langkah (MFA) admin: authenticator + kode cadangan, hanya lewat /admin/login. */
class MfaAdminTest extends TestCase
{
    use RefreshDatabase;

    protected $seed = true;

    protected function beforeRefreshingDatabase(): void
    {
        Storage::fake('public');
    }

    public function test_migration_menambah_kolom_mfa(): void
    {
        $this->assertTrue(Schema::hasColumns('users', ['app_authentication_secret', 'app_authentication_recovery_codes']));
    }

    public function test_admin_ditolak_di_halaman_masuk_pelanggan(): void
    {
        $pesan = 'Email atau kata sandi salah. Admin masuk lewat halaman /admin/login.';

        // Admin dengan kata sandi benar, admin dengan kata sandi salah, dan email yang tidak ada
        // mendapat pesan yang sama, sehingga tidak terlihat akun mana yang admin.
        foreach ([
            ['email' => 'admin@kaba.id', 'password' => 'admin123', 'ingat' => '1'],
            ['email' => 'admin@kaba.id', 'password' => 'salah'],
            ['email' => 'tidak-ada@contoh.id', 'password' => 'admin123'],
        ] as $isian) {
            $this->from('/masuk')
                ->post('/masuk', $isian)
                ->assertRedirect('/masuk')
                ->assertSessionHasErrors(['email' => $pesan]);
            $this->assertGuest();
        }
    }

    public function test_percobaan_masuk_ke_sebelas_dalam_semenit_ditolak(): void
    {
        for ($i = 1; $i <= 10; $i++) {
            $this->from('/masuk')
                ->post('/masuk', ['email' => 'budi@contoh.id', 'password' => 'salah'])
                ->assertRedirect('/masuk');
        }

        // Kata sandi benar pun ditolak sampai batasnya habis.
        $this->post('/masuk', ['email' => 'budi@contoh.id', 'password' => 'budi123'])
            ->assertTooManyRequests();
        $this->assertGuest();

        $this->travel(61)->seconds();
        $this->post('/masuk', ['email' => 'budi@contoh.id', 'password' => 'budi123'])
            ->assertRedirect(route('menu.index'));
        $this->assertAuthenticated();
    }

    public function test_pelanggan_tetap_masuk_lewat_halaman_masuk(): void
    {
        $this->post('/masuk', ['email' => 'budi@contoh.id', 'password' => 'budi123'])
            ->assertRedirect(route('menu.index'));

        $this->assertAuthenticatedAs(User::where('email', 'budi@contoh.id')->sole());
    }

    public function test_admin_tanpa_mfa_wajib_memasang_authenticator(): void
    {
        $admin = User::where('role', 'admin')->sole();
        $halamanPasang = Filament::getPanel('admin')->getSetUpRequiredMultiFactorAuthenticationUrl();

        $this->actingAs($admin)->get('/admin')->assertRedirect($halamanPasang);
        $this->actingAs($admin)->get('/admin/orders')->assertRedirect($halamanPasang);
        $this->actingAs($admin)->get($halamanPasang)->assertOk();
    }

    public function test_masuk_admin_meminta_kode_authenticator(): void
    {
        $admin = $this->adminDenganMfa();
        $kode = AppAuthentication::make()->getCurrentCode($admin);
        $kodeSalah = str_pad((string) (((int) $kode + 1) % 1000000), 6, '0', STR_PAD_LEFT);

        $login = Livewire::test(Login::class)
            ->fillForm(['email' => 'admin@kaba.id', 'password' => 'admin123'])
            ->call('authenticate');

        // Kata sandi benar saja belum cukup: muncul langkah kedua.
        $this->assertGuest();
        $this->assertNotNull($login->get('userUndertakingMultiFactorAuthentication'));

        $login->set('data.multiFactor.app.code', $kodeSalah)
            ->call('authenticate')
            ->assertHasErrors();
        $this->assertGuest();

        $login->set('data.multiFactor.app.code', $kode)
            ->call('authenticate')
            ->assertHasNoErrors();
        $this->assertAuthenticatedAs($admin);
    }

    public function test_masuk_admin_dengan_kode_cadangan_sekali_pakai(): void
    {
        $admin = $this->adminDenganMfa();
        $penyedia = AppAuthentication::make()->recoverable();
        $kodeCadangan = $penyedia->generateRecoveryCodes();
        $penyedia->saveRecoveryCodes($admin, $kodeCadangan);
        $this->assertCount(8, $kodeCadangan);

        $masukDenganCadangan = fn () => Livewire::test(Login::class)
            ->fillForm(['email' => 'admin@kaba.id', 'password' => 'admin123'])
            ->call('authenticate')
            ->set('data.multiFactor.app.useRecoveryCode', true)
            ->set('data.multiFactor.app.recoveryCode', $kodeCadangan[0])
            ->call('authenticate');

        $masukDenganCadangan()->assertHasNoErrors();
        $this->assertAuthenticatedAs($admin);
        $this->assertCount(7, $admin->fresh()->getAppAuthenticationRecoveryCodes());

        // Kode yang sudah dipakai tidak bisa dipakai lagi.
        auth()->logout();
        $masukDenganCadangan()->assertHasErrors();
        $this->assertGuest();
    }

    public function test_rahasia_dan_kode_cadangan_tersimpan_terenkripsi(): void
    {
        $admin = $this->adminDenganMfa();
        $penyedia = AppAuthentication::make()->recoverable();
        $kodeCadangan = $penyedia->generateRecoveryCodes();
        $penyedia->saveRecoveryCodes($admin, $kodeCadangan);

        $mentah = DB::table('users')->where('id', $admin->id)->first();
        $this->assertNotSame($admin->getAppAuthenticationSecret(), $mentah->app_authentication_secret);
        $this->assertStringNotContainsString($admin->getAppAuthenticationSecret(), $mentah->app_authentication_secret);
        $this->assertStringNotContainsString($kodeCadangan[0], $mentah->app_authentication_recovery_codes);

        $this->assertArrayNotHasKey('app_authentication_secret', $admin->toArray());
        $this->assertArrayNotHasKey('app_authentication_recovery_codes', $admin->toArray());
    }
}
