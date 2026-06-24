<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckLobby
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        $activeLobby = $user?->lobby()->where('status', 'open')->first();

        if ($activeLobby) {
            return redirect()->route('lobbies.show', $activeLobby);
        }

        return $next($request);
    }
}
