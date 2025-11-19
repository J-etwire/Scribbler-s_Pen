<header class="fixed top-0 left-0 w-full h-16 bg-[#0c0f1a] backdrop-blur-md border-b border-white/10 text-white flex items-center justify-between px-6 z-50 shadow-md">
    <div class="flex items-center gap-3">
        <button id="menu-toggle" class="text-2xl leading-none hover:opacity-80"><i class="fa-solid fa-bars"></i></button>
        <span class="text-lg font-bold tracking-wide">Scribbler's Pen</span>
    </div>
    @auth
        <div class="relative">
            <div class="flex items-center gap-2 ">
                <span class="text-sm font-medium hidden sm:inline">{{ Auth::user()->username }}</span>
                <button id="profileButton" class="focus:outline-none hover:opacity-30">
                    <i class="fa-solid fa-circle-user text-2xl"></i>
                </button>
            </div>
            <!-- Dropdown -->
            <div id="profileDropdown" class="absolute right-0 mt-3 w-48 bg-blue-950 text-white border rounded-xl shadow-lg hidden">
                <a href="{{route('settings.profile')}}" class="block px-4 py-2 hover:bg-white/20 transition">Settings</a>
                <a href="{{ route('history.index') }}" class="border-b border-gray-400 block px-4 py-2 hover:bg-white/20 transition">History</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left px-4 py-2 hover:bg-white/20 text-red-400 transition">Logout<i class="fa-solid fa-arrow-right-to-bracket"></i></button>
                </form>
            </div>
        </div>
    @else
        <a href="{{ route('page.login') }}" 
           class="bg-linear-to-r from-cyan-500 to-indigo-500 px-5 py-2 rounded-lg font-semibold hover:opacity-90 transition">
            Login
        </a>
    @endauth
</header>

<!-- It is never too late to be what you might have been. - George Eliot -->