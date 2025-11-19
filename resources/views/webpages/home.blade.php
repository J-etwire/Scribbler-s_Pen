<x-layout title="Home">
    <div class="min-h-screen w-full px-4 md:px-12 lg:px-20 pb-20">
        {{--WELCOME Section--}}
        <section class="text-center mb-16">
            @auth
            <h1 class="text-4xl md:text-5xl font-bold mb-4 bg-clip-text text-transparent bg-cyan-500">
                WELCOME BACK to Scribbler's Pen, {{ Auth::user()->fname }}.
            </h1>
            @else
            <h1 class="text-4xl md:text-5xl font-bold mb-4 bg-clip-text text-transparent bg-cyan-500 {{--bg-gradient-to-r from-blue-600 to-purple-600--}}">
                WELCOME to Scribbler's Pen.
            </h1>
            @endauth
        </section>
        {{--HERO SECTION--}}
        <section class="text-center mb-16">
            <h1 class="text-3xl md:text-4xl font-bold mb-4 bg-clip-text text-transparent bg-linear-to-r from-blue-600 to-purple-600">
                Rewrite. Refine. Understand.
            </h1>
            <p class="text-lg text-gray-400 max-w-2xl mx-auto">
                Transform your writing with natural paraphrasing and clear summarisation — powered by Cohere, a fast, accurate AI.
            </p>
            <div class="mt-8 flex flex-wrap justify-center gap-4">
                <a href="{{route('page.paraphrase')}}" class="px-6 py-3 bg-blue-600 text-white rounded-lg shadow hover:bg-blue-700 transition">
                    Start Paraphrasing
                </a>
                <a href="{{route('page.summarise')}}" class="px-6 py-3 bg-purple-600 text-white rounded-lg shadow hover:bg-purple-700 transition">
                    Start Summarising
                </a>
                @guest
                <a href="/signup" class="px-6 py-3 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300 transition">
                    Create an Account
                </a>
                @endguest
            </div>
        </section>
        {{--FEATURES SECTION--}}
        <section class="grid md:grid-cols-3 gap-6 mb-20">
            <div class="p-6 backdrop-blur-lg bg-white/50 shadow rounded-xl border border-white/30">
                <h3 class="font-semibold text-violet-700 text-xl mb-2"><i class="fa-solid fa-file-pen"></i> Smart Paraphrasing</h3>
                <p class="text-gray-700">
                    Rewrite your text naturally while keeping the original meaning intact.
                </p>
            </div>
            <div class="p-6 backdrop-blur-lg bg-white/50 shadow rounded-xl border border-white/30">
                <h3 class="font-semibold text-violet-700 text-xl mb-2"><i class="fa-solid fa-book"></i> Clear Summaries</h3>
                <p class="text-gray-700">
                    Get concise, accurate summaries of longer content in seconds.
                </p>
            </div>
            <div class="p-6 backdrop-blur-lg bg-white/50 shadow rounded-xl border border-white/30">
                <h3 class="font-semibold text-violet-700 text-xl mb-2"><i class="fa-solid fa-lock"></i> Secure History</h3>
                <p class="text-gray-700">
                    All your results are saved privately so you can access them anytime.
                </p>
            </div>
        </section>
    </div>
</x-layout>
