<x-app-layout>
    <h2 class="text-xl font-bold mb-4">Nieuwe Lobby</h2>

    <form method="POST" action="{{ route('lobbies.store') }}">
        @csrf
        <input type="text" name="name" placeholder="Naam van lobby" class="border p-2 w-full mb-2">
        <button class="bg-blue-500 text-white px-4 py-2 rounded">Aanmaken</button>
    </form>
</x-app-layout>
