<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <title>Sign Up</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex items-center justify-center bg-[linear-gradient(135deg,#0c0c0c_0%,#1a1a2e_15%,#16213e_35%,#0f3460_50%,#533a7d_70%,#8b5a8c_85%,#a0616a_100%)] p-4">
    <div class="w-full max-w-md">
        <div class="bg-white/10 backdrop-blur-xl border border-white/20 rounded-2xl shadow-xl p-8">
            <div class="text-center mb-8">
                <h2 class="text-3xl font-bold text-white">Create Account</h2>
                <p class="text-white/70">Join us today</p>
            </div>
            {{-- Signup Form --}}
            <form action="{{route('page.signup')}}" method="POST" class="space-y-6">
                @csrf
                <div>
                    <label for="fname" class="block text-sm text-white/80 mb-1">First Name</label>
                    <input autofocus placeholder="First Name" type="text" name="fname" id="fname" required class="w-full bg-white/10 text-white rounded-lg px-4 py-3 outline-none focus:ring-2 focus:ring-cyan-400 border border-white/20">
                </div>
                <div>
                    <label for="lname" class="block text-sm text-white/80 mb-1">Last Name</label>
                    <input placeholder="Last Name" type="text" name="lname" id="lname" required class="w-full bg-white/10 text-white rounded-lg px-4 py-3 outline-none focus:ring-2 focus:ring-cyan-400 border border-white/20">
                </div>
                <div>
                    <label for="username" class="block text-sm text-white/80 mb-1">Username</label>
                    <input placeholder="Username" type="text" name="username" id="username" required class="w-full bg-white/10 text-white rounded-lg px-4 py-3 outline-none focus:ring-2 focus:ring-cyan-400 border border-white/20">
                </div>
                <div>
                    <label for="email" class="block text-sm text-white/80 mb-1">Email</label>
                    <input placeholder="Email" type="email" name="email" id="email" required class="w-full bg-white/10 text-white rounded-lg px-4 py-3 outline-none focus:ring-2 focus:ring-cyan-400 border border-white/20">
                </div>
                <div>
                    <label for="password" class="block text-sm text-white/80 mb-1">Password</label>
                    <input type="password" name="password" id="password" required class="w-full bg-white/10 text-white rounded-lg px-4 py-3 outline-none focus:ring-2 focus:ring-cyan-400 border border-white/20">
                </div>
                <div>
                    <label for="password_confirmation" class="block text-sm text-white/80 mb-1">Confirm Password</label>
                    <input type="password" name="password_confirmation" id="password_confirmation" required class="w-full bg-white/10 text-white rounded-lg px-4 py-3 outline-none focus:ring-2 focus:ring-cyan-400 border border-white/20">
                </div>
                <button type="submit"
                    class="w-full py-3 rounded-lg bg-gradient-to-r from-indigo-500 to-cyan-400 text-white font-semibold hover:opacity-90 transition">
                    Create Account
                </button>
            </form>
            {{-- Divider --}}
            <div class="flex items-center my-6">
                <div class="flex-1 h-px bg-white/20"></div>
                <span class="mx-3 text-white/60 text-sm">or</span>
                <div class="flex-1 h-px bg-white/20"></div>
            </div>
            {{-- Login Link --}}
            <div class="text-center mt-6">
                <p class="text-white/70 text-sm">
                    Already have an account?
                    <a href="{{ route('page.login') }}" class="text-cyan-300 hover:text-white transition font-medium">
                        Sign in
                    </a>
                </p>
            </div>
        </div>
    </div>

    <script>
        const toggle = document.getElementById('togglePassword');
        const toggleConfirm = document.getElementById('togglePasswordConfirm');
        const password = document.getElementById('password');
        const confirmPassword = document.getElementById('password_confirmation');

        toggle.addEventListener('click', () => {
            password.type = password.type === 'password' ? 'text' : 'password';
        });
        toggleConfirm.addEventListener('click', () => {
            confirmPassword.type = confirmPassword.type === 'password' ? 'text' : 'password';
        });
    </script>
</body>
</html>
