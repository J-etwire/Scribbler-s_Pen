<x-layout title="History">
    <h1 class="text-3xl font-bold text-white mb-6">Your History</h1>
    @if ($items->isEmpty())
        <p class="text-white/70">No saved history yet.</p>
    @else
    <div class="space-y-4">
        @foreach ($items as $item)
            <a href="{{ route('history.show', $item->uuid) }}" class="block bg-white/10 border border-white/20 rounded-lg p-4 hover:bg-white/20 transition">
                <div class="flex justify-between">
                    <span class="text-cyan-300 font-semibold">
                        {{ ucfirst($item->type) }}
                    </span>
                    <span class="text-white/50 text-sm">
                        {{ $item->created_at->diffForHumans() }}
                    </span>
                </div>
                <p class="mt-2 text-white/80 line-clamp-2">
                    {{ Str::limit($item->output_text, 120) }}
                </p>
            </a>
        @endforeach
    </div>
    @endif
</x-layout>