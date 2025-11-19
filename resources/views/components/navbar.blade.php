<aside id="navbar" class="fixed top-16 left-0 h-[calc(100vh-4rem)] w-64 bg-white/10 backdrop-blur-xl border-r border-white/20 shadow-xl text-white transition-all duration-500 ease-in-out">
    <div class="flex items-center justify-between bg-[#0c0f1a] text-white font-bold text-lg px-5 py-3 shadow-md">
        <span>Menu</span>
    </div>
    <nav class="flex flex-col space-y-2 mt-5 px-5">
        <a href="/" class="rounded-lg px-4 py-2 transition {{ request()->is('/') ? 'bg-[#0c0f1a] text-white' : 'hover:bg-[#0c0f1a]' }}"><i class="fa-solid fa-house"></i> Home</a>
        <a href="{{ route('page.paraphrase') }}" class="rounded-lg px-4 py-2 transition {{ request()->is('paraphraser') ? 'bg-[#0c0f1a] text-white' : 'hover:bg-[#0c0f1a]' }}"><i class="fa-solid fa-file-pen"></i> Paraphraser</a>
        <a href="{{ route('page.summarise') }}" class="rounded-lg px-4 py-2 transition {{ request()->is('summariser') ? 'bg-[#0c0f1a] text-white' : 'hover:bg-[#0c0f1a]' }}"><i class="fa-solid fa-book"></i> Summariser</a>
    </nav>
</aside>

<!-- Waste no more time arguing what a good man should be, be one. - Marcus Aurelius -->