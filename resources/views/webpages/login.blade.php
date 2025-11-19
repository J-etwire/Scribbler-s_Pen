<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <title>Login</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex items-center justify-center bg-[linear-gradient(135deg,#0c0c0c_0%,#1a1a2e_15%,#16213e_35%,#0f3460_50%,#533a7d_70%,#8b5a8c_85%,#a0616a_100%)] p-4">
    <div class="w-full max-w-md">
        <div class="bg-white/10 backdrop-blur-xl border border-white/20 rounded-2xl shadow-xl p-8">
            <div class="text-center mb-8">
                <h2 class="text-3xl font-bold text-white">Welcome Back</h2>
                <p class="text-white/70">Sign in to your account</p>
            </div>
            {{-- Login Form --}}
            <form action="{{route('page.login')}}" method="POST" class="space-y-6">
                @csrf
                {{-- login --}}
                <div>
                    <label for="login" class="block text-sm text-white/80 mb-1">Email or Username</label>
                    <input type="text" name="login" id="login"
                        class="w-full bg-white/10 text-white placeholder-white/50 rounded-lg px-4 py-3 outline-none focus:ring-2 focus:ring-cyan-400 border border-white/20"
                        value="{{ old('login') }}" required autofocus>
                    @error('login')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                {{-- Password --}}
                <div>
                    <label for="password" class="block text-sm text-white/80 mb-1">Password</label>
                    <div class="relative">
                        <input type="password" name="password" id="password"
                            class="w-full bg-white/10 text-white placeholder-white/50 rounded-lg px-4 py-3 outline-none focus:ring-2 focus:ring-cyan-400 border border-white/20"
                            placeholder="********" required>
                        <button type="button" id="togglePassword" class="absolute right-3 top-1/2 -translate-y-1/2 text-white/60 hover:text-white transition">
                            <i class="fa-solid fa-eye-slash"></i>
                        </button>
                    </div>
                    @error('password')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                {{-- Remember me / Forgot password --}}
                <div class="flex items-center justify-between text-sm text-white/80">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" name="remember" class="accent-cyan-400">
                        <span>Remember me</span>
                    </label>
                    <a href="{{route('page.recovery')}}" class="text-cyan-300 hover:text-white transition">Forgot password?</a>
                </div>
                {{-- Submit button --}}
                <button type="submit"
                    class="w-full py-3 rounded-lg bg-linear-to-r from-indigo-500 to-cyan-400 text-white font-semibold hover:opacity-90 transition">
                    Sign In
                </button>
            </form>
            {{-- Divider --}}
            <div class="flex items-center my-6">
                <div class="flex-1 h-px bg-white/20"></div>
                <span class="mx-3 text-white/60 text-sm">or</span>
                <div class="flex-1 h-px bg-white/20"></div>
            </div>
            {{-- Signup link --}}
            <div class="text-center mt-6">
                <p class="text-white/70 text-sm">
                    Don't have an account?
                    <a href="{{ route('page.signup') }}" class="text-cyan-300 hover:text-white transition font-medium">
                        Sign up
                    </a>
                </p>
            </div>
        </div>
    </div>

    <script>
        const toggle = document.getElementById('togglePassword');
        const password = document.getElementById('password');
        toggle.addEventListener('click', () => {
            password.type = password.type === 'password' ? 'text' : 'password';
        });
    </script>
</body>
</html>
