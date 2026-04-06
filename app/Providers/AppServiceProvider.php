<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;
use App\Helpers\Helpers;

class AppServiceProvider extends ServiceProvider
{
    public function boot()
    {
        // Custom Blade directives
        Blade::directive('money', function ($expression) {
            return "<?php echo App\Helpers\Helpers::formatMoney($expression); ?>";
        });

        Blade::directive('date', function ($expression) {
            return "<?php echo App\Helpers\Helpers::formatDate($expression); ?>";
        });

        Blade::directive('datetime', function ($expression) {
            return "<?php echo App\Helpers\Helpers::formatDateTime($expression); ?>";
        });

        Blade::directive('truncate', function ($expression) {
            list($text, $length) = explode(',', str_replace(['(', ')', ' '], '', $expression));
            return "<?php echo App\Helpers\Helpers::truncate($text, $length); ?>";
        });

        Blade::directive('timeAgo', function ($expression) {
            return "<?php echo App\Helpers\Helpers::timeAgo($expression); ?>";
        });

        Blade::directive('phone', function ($expression) {
            return "<?php echo App\Helpers\Helpers::formatPhoneNumber($expression); ?>";
        });

        Blade::directive('userName', function ($expression) {
            return "<?php echo App\Helpers\Helpers::getUserFullName($expression); ?>";
        });

        Blade::directive('remainingBalance', function ($expression) {
            list($total, $paid) = explode(',', str_replace(['(', ')', ' '], '', $expression));
            return "<?php echo App\Helpers\Helpers::formatMoney(App\Helpers\Helpers::getRemainingBalance($total, $paid)); ?>";
        });
    }
}
