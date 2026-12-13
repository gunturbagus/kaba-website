<?php

namespace App\Providers\Filament;

use App\Support\Aset;
use Filament\Auth\MultiFactor\App\AppAuthentication;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\View\PanelsRenderHook;
use Filament\Widgets\AccountWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->login()
            ->profile(isSimple: false)
            // Admin wajib verifikasi dua langkah: aplikasi authenticator, dengan kode cadangan.
            // Admin yang belum memasangnya diarahkan ke halaman pemasangan sebelum bisa membuka panel.
            ->multiFactorAuthentication([
                AppAuthentication::make()
                    ->brandName('KABA')
                    ->recoverable(),
            ], isRequired: true)
            ->brandName('kaba')
            ->colors(['primary' => [
                50 => '#f1f7f3',
                100 => '#e4f3ea',
                200 => '#c5e3d2',
                300 => '#97ccb0',
                400 => '#17845a',
                500 => '#137750',
                600 => '#0f6b45',
                700 => '#0a4a30',
                800 => '#083b27',
                900 => '#062d1e',
                950 => '#031a11',
            ]])
            ->font('Plus Jakarta Sans')
            ->darkMode(false)
            ->topNavigation()
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn (): string => '<link rel="stylesheet" href="'.Aset::url('css/kaba-admin.css').'">',
            )
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                AccountWidget::class,
            ])
            ->middleware([
                DisableBladeIconComponents::class,
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                AuthenticateSession::class,
                SubstituteBindings::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
