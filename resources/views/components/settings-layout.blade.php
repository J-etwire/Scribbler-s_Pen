<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Settings</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[linear-gradient(135deg,#0c0c0c_0%,#1a1a2e_15%,#16213e_35%,#0f3460_50%,#533a7d_70%,#8b5a8c_85%,#a0616a_100%)] min-h-screen overflow-x-hidden text-white">
    <x-header />

    <div class="flex mt-16">
        {{-- SIDEBAR --}}
        <aside id="navbar" class="fixed p-6 top-16 left-0 h-[calc(100vh-4rem)] w-64 bg-[#0c0f1a] border-r border-white/20 shadow-xl text-white transition-all duration-500 ease-in-out">
            <h2 class="text-lg font-bold text-cyan-300 mb-4 hover:text-gray-500">
                <a href="/"><i class="fa-solid fa-arrow-left-long"></i> Return to Home</a>
            </h2>
            <h2 class="text-lg font-bold text-gray-300 mb-4">Settings</h2>
            <nav class="space-y-1">
                <a href="{{ route('settings.profile') }}" 
                   class="block px-3 py-2 rounded 
                   {{ request()->is('settings/profile') ? 'bg-gray-800 text-white' : 'hover:bg-gray-800' }}">
                   Profile
                </a>
                <a href="{{ route('settings.records') }}"
                   class="block px-3 py-2 rounded 
                   {{ request()->is('settings/records') ? 'bg-gray-800 text-white' : 'hover:bg-gray-800' }}">
                   Records
                </a>
                <a href="{{ route('settings.privacy') }}"
                   class="block px-3 py-2 rounded 
                   {{ request()->is('settings/privacy') ? 'bg-gray-800 text-white' : 'hover:bg-gray-800' }}">
                   Privacy & Security
                </a>
            </nav>
        </aside>
        {{-- MAIN PAGE CONTENT --}}
        <main id="main" class="transition-all duration-500 ml-88 flex-1 p-10">
            {{ $slot }}
        </main>
    </div>
    <script>
        // Sidebar toggle
        document.getElementById('menu-toggle').addEventListener('click', function() {
            const navbar = document.getElementById('navbar');
            const main = document.getElementById('main');
            navbar.classList.toggle('-translate-x-full');
            main.classList.toggle('ml-88');
            main.classList.toggle('ml-10');
        });

        // Profile dropdown toggle
        const profileBtn = document.getElementById('profileButton');
        const dropdown = document.getElementById('profileDropdown');
        if (profileBtn && dropdown) {
            profileBtn.addEventListener('click', () => {
                dropdown.classList.toggle('hidden');
            });
            window.addEventListener('click', (e) => {
                if (!profileBtn.contains(e.target) && !dropdown.contains(e.target)) {
                    dropdown.classList.add('hidden');
                }
            });
        }
    </script>
</body>
</html>
