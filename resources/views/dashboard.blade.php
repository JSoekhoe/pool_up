<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <h1 class="text-3xl font-bold text-indigo-600 mb-6">Welkom bij PoolUp, {{ auth()->user()->name }}!</h1>

        <!-- Actieknoppen -->
        <div class="flex flex-col sm:flex-row gap-4 mb-8">
            <a href="{{ route('lobbies.create') }}" class="flex-1 bg-indigo-500 hover:bg-indigo-600 text-white px-6 py-3 rounded-lg shadow-lg text-center font-semibold transition duration-200">
                Nieuwe Lobby Aanmaken
            </a>
            <a href="{{ route('lobbies.joinForm') }}" class="flex-1 bg-green-500 hover:bg-green-600 text-white px-6 py-3 rounded-lg shadow-lg text-center font-semibold transition duration-200">
                Lobby Joinen
            </a>
        </div>
    </div>
</x-app-layout>
