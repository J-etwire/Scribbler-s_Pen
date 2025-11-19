<x-settings-layout>
    <h1 class="text-2xl font-bold mb-6 text-blue-400">Profile Information</h1>
    <form action="{{ route('settings.profile.update') }}" method="POST" class="bg-gray-900 p-6 rounded-xl border border-gray-700 max-w-xl">
        @csrf
        <div class="mb-4">
            <label class="block mb-1">First Name</label>
            <input type="text" name="fname" value="{{ Auth::user()->fname }}" 
                class="w-full p-3 bg-gray-800 rounded border border-gray-700">
        </div>
        <div class="mb-4">
            <label class="block mb-1">Last Name</label>
            <input type="text" name="lname" value="{{ Auth::user()->lname }}" 
                class="w-full p-3 bg-gray-800 rounded border border-gray-700">
        </div>
        <div class="mb-4">
            <label class="block mb-1">Username</label>
            <input type="text" name="username" value="{{ Auth::user()->username }}" 
                class="w-full p-3 bg-gray-800 rounded border border-gray-700">
        </div>
        <div class="mb-4">
            <label class="block mb-1">Email</label>
            <input type="email" name="email" value="{{ Auth::user()->email }}" 
                class="w-full p-3 bg-gray-800 rounded border border-gray-700">
        </div>
        <button class="px-5 py-2 bg-blue-600 hover:bg-blue-700 rounded text-white font-semibold">
            Save Changes
        </button>
    </form>
</x-settings-layout>

<!-- Breathing in, I calm body and mind. Breathing out, I smile. - Thich Nhat Hanh -->