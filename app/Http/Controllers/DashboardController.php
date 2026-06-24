<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Als gebruiker al in een actieve lobby zit, redirect direct daarheen
        if ($user->lobby && $user->lobby->status === 'open') {
            return redirect()->route('lobbies.show', $user->lobby);
        }

        // Anders laat dashboard zien
        return view('dashboard');
    }
}
