<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DebugServiceProvider extends ServiceProvider
{
    public function boot()
    {
        if (env('APP_DEBUG', false)) {
            // Log all database queries
            DB::listen(function ($query) {
                Log::info('SQL Query', [
                    'sql' => $query->sql,
                    'bindings' => $query->bindings,
                    'time' => $query->time . 'ms'
                ]);
            });
        }
    }

    public function register()
    {
        //
    }
}
