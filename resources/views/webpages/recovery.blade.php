<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <title>Password Recovery</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex items-center justify-center bg-[linear-gradient(135deg,#0c0c0c_0%,#1a1a2e_15%,#16213e_35%,#0f3460_50%,#533a7d_70%,#8b5a8c_85%,#a0616a_100%)] p-4">
    <div class="w-full max-w-md">
        <div class="bg-white/10 backdrop-blur-xl border border-white/20 rounded-2xl shadow-xl p-8">
            <div class="text-center mb-6">
                <h2 class="text-2xl font-bold text-white">Forgot Your Password?</h2>
                <p class="text-white/70 text-sm mt-1">We’ll email you a password reset link.</p>
            </div>
            @if (session('status'))
                <div class="bg-green-500/20 text-green-200 text-sm p-3 rounded-lg mb-4">
                    {{ session('status') }}
                </div>
            @endif
            <form action="{{route('page.recovery')}}" method="POST"" class="space-y-5">
                @csrf
                <div>
                    <label for="email" class="block text-sm text-white/80 mb-1">Email Address</label>
                    <input type="email" name="email" id="email" required autofocus
                        class="w-full bg-white/10 text-white placeholder-white/50 rounded-lg px-4 py-3 outline-none focus:ring-2 focus:ring-cyan-400 border border-white/20"
                        placeholder="you@example.com" autofocus>
                    @error('email')
                        <p class="text-red-400 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <button type="submit"
                    class="w-full py-3 rounded-lg bg-gradient-to-r from-indigo-500 to-cyan-400 text-white font-semibold hover:opacity-90 transition">
                    Send Reset Link
                </button>
            </form>
            <div class="text-center mt-6">
                <a href="{{ route('page.login') }}" class="text-cyan-300 hover:text-white text-sm transition">
                    ← Back to Login
                </a>
            </div>
        </div>
    </div>
</body>
</html>
