<?php

namespace App\Models;

use Filament\Auth\MultiFactor\App\Concerns\InteractsWithAppAuthentication;
use Filament\Auth\MultiFactor\App\Concerns\InteractsWithAppAuthenticationRecovery;
use Filament\Auth\MultiFactor\App\Contracts\HasAppAuthentication;
use Filament\Auth\MultiFactor\App\Contracts\HasAppAuthenticationRecovery;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class User extends Authenticatable implements FilamentUser, HasAppAuthentication, HasAppAuthenticationRecovery
{
    // Verifikasi dua langkah admin: rahasia authenticator dan kode cadangan, tersimpan terenkripsi.
    use HasFactory, InteractsWithAppAuthentication, InteractsWithAppAuthenticationRecovery, Notifiable;

    protected $fillable = ['name', 'email', 'no_wa', 'role', 'password'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /** Hanya admin (pemilik) yang boleh masuk panel /admin. */
    public function canAccessPanel(Panel $panel): bool
    {
        return $this->role === 'admin';
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Pelanggan yang dicatat admin (penjualan di luar web). Tidak punya akun untuk login:
     * email dan kata sandinya acak. Nama yang sama memakai catatan yang sudah ada.
     */
    public static function catatPelanggan(string $nama, ?string $noWa = null): self
    {
        $nama = trim($nama);
        $noWa = trim((string) $noWa) ?: null;

        $user = self::where('email', 'like', '%@tanpa-akun.invalid')
            ->whereRaw('lower(name) = ?', [mb_strtolower($nama)])
            ->first()
            ?? new self([
                'name' => $nama,
                'email' => 'manual-'.Str::lower((string) Str::ulid()).'@tanpa-akun.invalid',
                'password' => Str::random(40),
                'role' => 'pelanggan',
            ]);

        $user->no_wa = $noWa ?? $user->no_wa;
        $user->save();

        return $user;
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }

    public function feedbacks(): HasMany
    {
        return $this->hasMany(Feedback::class);
    }
}
