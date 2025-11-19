<x-settings-layout>
    <h1 class="text-2xl font-bold mb-6 text-blue-400">Change Password</h1>
    <div class="bg-gray-900 p-6 rounded-xl border border-gray-700 max-w-xl mb-12">
        <form action="{{ route('settings.password.update') }}" method="POST">
            @csrf
            <div class="mb-4">
                <label class="block mb-1">Current Password</label>
                <input type="password" name="current_password" class="w-full p-3 bg-gray-800 border border-gray-700 rounded">
            </div>
            <div class="mb-4">
                <label class="block mb-1">New Password</label>
                <input type="password" name="new_password" class="w-full p-3 bg-gray-800 border border-gray-700 rounded">
            </div>
            <div class="mb-4">
                <label class="block mb-1">Confirm New Password</label>
                <input type="password" name="new_password_confirmation" class="w-full p-3 bg-gray-800 border border-gray-700 rounded">
            </div>
            <button class="px-5 py-2 bg-blue-600 hover:bg-blue-700 rounded text-white font-semibold">
                Update Password
            </button>
        </form>
    </div>
    {{-- ACCOUNT INFO --}}
    <h1 class="text-2xl font-bold mb-6 text-blue-400">Account Information</h1>
    <div class="bg-gray-900 p-6 rounded-xl border border-gray-700 max-w-xl mb-12">
        <p class="text-gray-300 mb-2"><strong>Registered:</strong> {{ Auth::user()->created_at->format('Y-m-d') }}</p>
        <p class="text-gray-300"><strong>Last Login:</strong> {{ Auth::user()->last_login ?? 'Unavailable' }}</p>
    </div>
    {{-- DELETE ACCOUNT --}}
    <h1 class="text-2xl font-bold mb-6 text-red-400">Delete Account</h1>
    <div class="bg-gray-900 p-6 rounded-xl border border-gray-700 max-w-xl">
        <p class="text-gray-300 mb-4">This action is permanent and cannot be undone.</p>
        <form action="{{ route('settings.account.delete') }}" method="POST">
            @csrf
            <label class="block mb-1">Enter Password to Confirm</label>
            <input type="password" name="password" class="w-full p-3 bg-gray-800 border border-gray-700 rounded mb-4">
            <button class="px-5 py-2 bg-red-600 hover:bg-red-700 rounded text-white font-semibold">
                Delete My Account
            </button>
        </form>
    </div>
</x-settings-layout>

<!-- No surplus words or unnecessary actions. - Marcus Aurelius -->