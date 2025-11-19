<x-settings-layout>
    <h1 class="text-2xl font-bold mb-6 text-blue-400">History Controls</h1>
    {{-- CLEAR HISTORY --}}
    <div class="bg-gray-900 p-6 rounded-xl border border-gray-700 max-w-xl mb-10">
        <h2 class="text-lg font-semibold mb-3 text-gray-300">Clear AI History</h2>
        <p class="text-gray-400 mb-4">This will permanently delete all paraphrasing and summarisation history.</p>
        <form action="{{ route('settings.records.clear') }}" method="POST">
            @csrf
            <button class="px-5 py-2 bg-red-600 hover:bg-red-700 rounded text-white font-semibold">
                Clear History
            </button>
        </form>
    </div>
    {{-- EXPORT DATA --}}
    <h1 class="text-2xl font-bold mb-6 text-blue-400">Export Data</h1>
    <div class="bg-gray-900 p-6 rounded-xl border border-gray-700 max-w-xl">
        <p class="text-gray-400 mb-4">
            Download all your account data, including history, in a secure JSON file.
        </p>
        <a href="{{ route('settings.export.download') }}"
        class="px-5 py-2 bg-purple-600 hover:bg-purple-700 rounded text-white font-semibold inline-block">
            Export JSON
        </a>
    </div>
</x-settings-layout>

<!-- Nothing in life is to be feared, it is only to be understood. Now is the time to understand more, so that we may fear less. - Marie Curie -->