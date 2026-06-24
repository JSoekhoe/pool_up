<x-app-layout>
    <div class="max-w-4xl mx-auto px-4 py-8">
        <h1 class="text-3xl font-bold text-indigo-600 mb-2">
            Ronde in lobby: {{ $round->lobby->name }} ({{ $round->status }})
        </h1>

        <p class="text-lg mb-4">
            Inleg: €{{ number_format($round->entry_fee, 2) }}
        </p>

        <h2 class="text-xl font-semibold mb-2">Deelnemers</h2>
        <ul class="mb-6">
            @foreach($round->lobby->users as $participant)
                <li>
                    {{ $participant->name }}
                    @if($round->winner_id === $participant->id)
                        <span class="text-green-500">(Winnaar)</span>
                    @endif
                </li>
            @endforeach
        </ul>

        @if($round->lobby->organizer_id === auth()->id() && $round->status === 'active')
            <h3 class="text-lg font-semibold mb-2">Stel winnaar in</h3>
            <form action="{{ route('rounds.setWinner', $round) }}" method="POST" class="flex gap-2">
                @csrf
                <select name="winner_id" class="border p-1 rounded">
                    @foreach($round->lobby->users as $participant)
                        <option value="{{ $participant->id }}">{{ $participant->name }}</option>
                    @endforeach
                </select>
                <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded-lg">
                    Winnaar instellen
                </button>
            </form>
        @endif

        <div class="mt-6">
            <a href="{{ route('dashboard') }}" class="bg-indigo-500 text-white px-4 py-2 rounded-lg">
                Terug naar Dashboard
            </a>
        </div>
    </div>
</x-app-layout>
