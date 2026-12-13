<?php

namespace Tests;

use App\Models\User;
use Filament\Auth\MultiFactor\App\AppAuthentication;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    /** Admin hasil seeder yang sudah memasang aplikasi authenticator (MFA wajib untuk panel admin). */
    protected function adminDenganMfa(): User
    {
        $admin = User::where('role', 'admin')->firstOrFail();

        if (blank($admin->getAppAuthenticationSecret())) {
            $admin->saveAppAuthenticationSecret(AppAuthentication::make()->generateSecret());
        }

        return $admin;
    }
}
