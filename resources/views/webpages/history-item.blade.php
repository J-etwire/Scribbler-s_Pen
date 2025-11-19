<x-layout>
    <h1 class="text-3xl font-bold text-white mb-6">{{ ucfirst($item->type) }} Result</h1>
    <div class="bg-white/10 border border-white/20 rounded-lg p-6 text-white">
        <h2 class="text-xl font-semibold mb-2">Original Text</h2>
        <p class="mb-6 whitespace-pre-line">{{ $item->original_text }}</p>
        <h2 class="text-xl font-semibold mb-2">Output Text</h2>
        <p class="whitespace-pre-line">{{ $item->output_text }}</p>
    </div>
    <form action="{{ route('history.delete', $item->uuid) }}" method="POST" class="mt-6">
        @csrf
        @method('DELETE')

        <button class="bg-red-500 px-4 py-2 rounded-lg text-white hover:bg-red-600">
            Delete
        </button>
    </form>
</x-layout>