@props(['title' => 'Quillbot Clone'])
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title }}</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[linear-gradient(135deg,#0c0c0c_0%,#1a1a2e_15%,#16213e_35%,#0f3460_50%,#533a7d_70%,#8b5a8c_85%,#a0616a_100%)] min-h-screen overflow-x-hidden text-white">
    {{-- Header --}}
    <x-header />
    {{-- Sidebar Navbar --}}
    <x-navbar />
    {{-- Main Content --}}
    <main id="main" class="transition-all duration-500 ml-64 mt-20 p-8">
        {{ $slot }}
    </main>
    <script>
        // Sidebar toggle
        document.getElementById('menu-toggle').addEventListener('click', function() {
            const navbar = document.getElementById('navbar');
            const main = document.getElementById('main');
            navbar.classList.toggle('-translate-x-full');
            main.classList.toggle('ml-64');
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

<!-- It always seems impossible until it is done. - Nelson Mandela -->