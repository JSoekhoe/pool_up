<?php

namespace App\Http\Controllers;

use App\Models\Round;
use Illuminate\Http\Request;

class RoundController extends Controller
{
    public function show(Round $round)
    {
        // Laad de lobby en deelnemers
        $round->load('lobby.users'); // lobby + users
        return view('rounds.show', compact('round'));
    }

    // Winnaar instellen
    public function setWinner(Round $round, Request $request)
    {
        $request->validate([
            'winner_id' => 'required|exists:users,id',
        ]);

        $round->update([
            'winner_id' => $request->winner_id,
            'status' => 'finished',
        ]);

        return redirect()->route('rounds.show', $round)
            ->with('success', 'Winnende speler ingesteld!');
    }
}
