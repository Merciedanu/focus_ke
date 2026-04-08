<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

class VerifyCsrfToken extends Middleware
{
    protected $except = [
        'student/cart/add',
        'student/cart/remove/*',
        'student/cart/update/*',
        'api/*',
    ];
}
