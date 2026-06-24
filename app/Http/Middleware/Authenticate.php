<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;

class Authenticate extends Middleware
{
    protected function redirectTo($request): ?string
    {
        // Als de gebruiker niet is ingelogd, stuur naar login
        return $request->expectsJson() ? null : route('login');
    }
}
