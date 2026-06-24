<x-app-layout>
    <h2 class="text-xl font-bold mb-4">Lobby joinen</h2>

    <form method="POST" action="{{ route('lobbies.join') }}">
        @csrf
        <input type="text" name="code" maxlength="8" placeholder="8-cijferige code" class="border p-2 w-full mb-2">
        <button class="bg-green-500 text-white px-4 py-2 rounded">Join</button>
    </form>
</x-app-layout>
