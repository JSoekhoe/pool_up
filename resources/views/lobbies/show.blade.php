<x-app-layout>
    <div class="max-w-4xl mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold text-indigo-600 mb-2">{{ $lobby->name }} ({{ $lobby->status }})</h1>

        <p class="text-lg mb-4">
            Lobby Code: <span class="font-mono text-indigo-700">{{ $lobby->code }}</span>
        </p>

        <h2 class="text-xl font-semibold mb-2">Deelnemers</h2>
        <ul class="mb-6">
            @foreach($lobby->users as $participant)
                <li>{{ $participant->name }}
                    @if($participant->id === $lobby->organizer_id)
                        <span class="text-indigo-500">(Organizer)</span>
                    @endif
                </li>
            @endforeach
        </ul>

        <div class="flex gap-2">
            @if($lobby->organizer_id === auth()->id() && $lobby->status === 'open')
                <form action="{{ route('lobbies.startRound', $lobby) }}" method="POST" class="flex gap-2">
                    @csrf
                    <input type="number" name="entry_fee" placeholder="Inleg (€)" class="border p-1 rounded w-32">
                    <button type="submit" class="bg-yellow-500 text-white px-4 py-2 rounded-lg">Start Ronde</button>
                </form>
            @endif
            <form action="{{ route('lobbies.leave', $lobby) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded-lg">Verlaat Lobby</button>
            </form>
        </div>
    </div>
</x-app-layout>
