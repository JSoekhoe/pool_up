<?php

namespace App\Http\Controllers;

use App\Models\Lobby;
use Illuminate\Http\Request;

class LobbyController extends Controller
{
    // Toon alle lobbies van de gebruiker
    public function index()
    {
        $user = auth()->user();
        $lobbies = Lobby::where('organizer_id', $user->id)->get();
        return view('lobbies.index', compact('lobbies'));
    }

    // Formulier om lobby te maken
    public function create()
    {
        return view('lobbies.create');
    }

    // Nieuwe lobby opslaan
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255'
        ]);

        $user = auth()->user();

        // Controleer of gebruiker al in een lobby zit
        if ($user->lobby) {
            return redirect()->back()->withErrors(['name' => 'Je zit al in een actieve lobby.']);
        }

        $lobby = Lobby::create([
            'name' => $request->name,
            'code' => rand(10000000, 99999999),
            'organizer_id' => $user->id,
            'status' => 'open',
        ]);

        // Koppel gebruiker aan lobby
        $user->lobby()->associate($lobby);
        $user->save();

        return redirect()->route('lobbies.show', $lobby);
    }

    // Show lobby detail
    public function show(Lobby $lobby)
    {
        // Laad de deelnemers
        $lobby->load('users');

        return view('lobbies.show', [
            'lobby' => $lobby,
            'participants' => $lobby->users, // optioneel, voor overzicht in de view
        ]);
    }


    // Formulier om code in te vullen
    public function joinForm()
    {
        return view('lobbies.join');
    }

    // Join bestaande lobby
    public function join(Request $request)
    {
        $request->validate(['code' => 'required|digits:8']);
        $lobby = Lobby::where('code', $request->code)->where('status', 'open')->first();

        if (!$lobby) {
            return back()->withErrors(['code' => 'Ongeldige of gesloten lobby.']);
        }

        $user = auth()->user();

        if ($user->lobby) {
            return back()->withErrors(['code' => "Je zit al in een lobby '{$user->lobby->name}'."]);
        }

        $user->lobby()->associate($lobby);
        $user->save();

        return redirect()->route('lobbies.show', $lobby);
    }

    // Leave lobby
    public function leave()
    {
        $user = auth()->user();
        $lobby = $user->lobby;

        if (!$lobby) {
            return redirect()->route('dashboard');
        }

        // Koppel gebruiker los van de lobby
        $user->lobby()->dissociate();
        $user->save();

        // Als niemand meer in de lobby zit → sluit de lobby
        if ($lobby->users()->count() === 0) {
            $lobby->update(['status' => 'closed']);
        } else {
            // Als de vertrekkende gebruiker de organizer was
            if ($lobby->organizer_id === $user->id) {
                // Kies een nieuwe organizer (bijvoorbeeld de eerste deelnemer)
                $newOrganizer = $lobby->users()->first();
                $lobby->update(['organizer_id' => $newOrganizer->id]);
            }
        }

        return redirect()->route('dashboard');
    }

    // Start een ronde
    public function startRound(Lobby $lobby, Request $request)
    {
        $request->validate(['entry_fee' => 'required|numeric|min:0.1']);

        $round = $lobby->rounds()->create([
            'entry_fee' => $request->entry_fee,
            'status' => 'active',
        ]);

        return redirect()->route('rounds.show', $round);
    }
}
