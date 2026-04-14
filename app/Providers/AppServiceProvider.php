<?php

namespace App\Providers;

use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        View::composer('layouts.app', function ($view) {
            $siteLogo = null;
            $siteName = 'FOCUS Kenya';

            if (Schema::hasTable('settings')) {
                $logoSetting = DB::table('settings')->where('key', 'site_logo')->first();
                $nameSetting = DB::table('settings')->where('key', 'site_name')->first();

                $siteLogo = $logoSetting ? $logoSetting->value : null;
                $siteName = $nameSetting ? $nameSetting->value : 'FOCUS Kenya';
            }

            $view->with('siteLogo', $siteLogo);
            $view->with('siteName', $siteName);
            $view->with('hasLogo', $siteLogo && file_exists(public_path($siteLogo)));
        });
    }

    public function register(): void
    {
        //
    }
}
