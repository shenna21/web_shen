<x-app-layout>
    <div class="min-h-screen bg-[#fff5f5] text-gray-900">
        <div class="py-10">
            <div class="max-w-4xl mx-auto px-2">

                <!-- HEADER -->
                <div class="mb-10 border-b pb-6 border-gray-200">
                    <div class="flex justify-between items-center">
                        <div>
                            <h1 class="text-3xl font-bold text-gray-900">
                                Profile Settings
                            </h1>
                            <p class="text-gray-600 mt-1">
                                Manage your account settings
                            </p>
                        </div>

                        <div class="flex items-center gap-3 bg-white shadow-md px-4 py-2 rounded-xl border border-gray-200">
                            <div class="w-5 h8 flex items-center justify-center rounded-full bg-[#800000] text-white font-bold">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                            <div>
                                <p class="text-sm font-semibold">{{ $user->name }}</p>
                                <p class="text-xs text-gray-500">{{ $user->email }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">

                    <!-- SIDEBAR -->
                    <div class="bg-white shadow-lg rounded-xl border border-gray-200 p-5 
            lg:sticky lg:top-6 h-fit max-w-sm w-full">
                        <h3 class="font-semibold mb-4 text-[#800000]">Account Overview</h3>

                        <div class="space-y-3 text-sm">
                            <div class="flex justify-between">
                                <span class="text-gray-500">Member since</span>
                                <span class="font-medium">
                                    {{ $user->created_at->format('M d, Y') }}
                                </span>
                            </div>

                            <div class="flex justify-between">
                                <span class="text-gray-500">Status</span>
                                <span class="text-green-600 font-medium">Active</span>
                            </div>

                            <div class="flex justify-between">
                                <span class="text-gray-500">Email</span>
                                <span class="text-sm">
                                    {{ $user->email_verified_at ? 'Verified' : 'Pending' }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- MAIN -->
                    <div class="lg:col-span-2 space-y-8">

                        <!-- PROFILE -->
                        <div class="bg-white shadow-md rounded-lg max-w-2xl mx-auto border border-gray-200">
                            <div class="p-6 border-b">
                                <h2 class="text-xl font-bold text-gray-900">
                                    Profile Information
                                </h2>
                            </div>

                            <div class="p-6">
                                <form method="POST" action="{{ route('admin.profile.update') }}" class="space-y-6">
                                    @csrf
                                    @method('PATCH')

                                    <!-- NAME -->
                                    <div>
                                        <label class="block text-sm font-medium mb-2">
                                            Name
                                        </label>
                                        <input type="text" name="name"
                                            value="{{ old('name', $user->name) }}"
                                            class="w-full border border-gray-300 rounded-lg px-4 py-3 
                                            focus:ring-2 focus:ring-[#800000] focus:border-[#800000]">
                                    </div>

                                    <!-- EMAIL -->
                                    <div>
                                        <label class="block text-sm font-medium mb-2">
                                            Email
                                        </label>
                                        <input type="email" name="email"
                                            value="{{ old('email', $user->email) }}"
                                            class="w-full border border-gray-300 rounded-lg px-4 py-3 
                                            focus:ring-2 focus:ring-[#800000] focus:border-[#800000]">
                                    </div>

                                    <div class="text-right">
                                        <button class="px-6 py-3 rounded-lg text-white font-semibold
                                            bg-gradient-to-r from-[#800000] to-black
                                            hover:from-[#660000] hover:to-gray-900 transition">
                                            Save Changes
                                        </button>
                                    </div>

                                    @if(session('status') === 'profile-updated')
                                        <p class="text-green-600 text-sm">
                                            Profile updated successfully.
                                        </p>
                                    @endif
                                </form>
                            </div>
                        </div>

                        <!-- PASSWORD -->
                        <div class="blg:col-span-2 space-y-6 max-w-3xl mx-auto">
                            <div class="p-6 border-b">
                                <h2 class="text-xl font-bold">
                                    Update Password
                                </h2>
                            </div>

                            <div class="p-6">
                                <form method="POST" action="{{ route('admin.profile.update-password') }}" class="space-y-6">
                                    @csrf
                                    @method('PATCH')

                                    <input type="password" name="current_password"
                                        placeholder="Current Password"
                                        class="w-full border border-gray-300 rounded-lg px-4 py-3 
                                        focus:ring-2 focus:ring-[#800000]">

                                    <input type="password" name="password"
                                        placeholder="New Password"
                                        class="w-full border border-gray-300 rounded-lg px-4 py-3 
                                        focus:ring-2 focus:ring-[#800000]">

                                    <input type="password" name="password_confirmation"
                                        placeholder="Confirm Password"
                                        class="w-full border border-gray-300 rounded-lg px-4 py-3 
                                        focus:ring-2 focus:ring-[#800000]">

                                    <div class="text-right">
                                        <button class="px-6 py-3 rounded-lg text-white font-semibold
                                            bg-gradient-to-r from-[#800000] to-black
                                            hover:from-[#660000] hover:to-gray-900 transition">
                                            Update Password
                                        </button>
                                    </div>

                                    @if(session('status') === 'password-updated')
                                        <p class="text-green-600 text-sm">
                                            Password updated successfully.
                                        </p>
                                    @endif
                                </form>
                            </div>
                        </div>

                        <!-- DELETE -->
                        <div class="bg-white shadow-xl rounded-xl border border-red-200">
                            <div class="p-6 border-b">
                                <h2 class="text-xl font-bold text-red-600">
                                    Delete Account
                                </h2>
                            </div>

                            <div class="p-6 space-y-4">
                                <p class="text-sm text-gray-600">
                                    This action is permanent.
                                </p>

                                <form method="POST" action="{{ route('admin.profile.destroy') }}">
                                    @csrf
                                    @method('DELETE')

                                    <input type="password" name="password"
                                        placeholder="Confirm password"
                                        class="w-full border border-gray-300 rounded-lg px-4 py-3 
                                        focus:ring-2 focus:ring-red-500">

                                    <div class="text-right mt-4">
                                        <button onclick="return confirm('Delete account permanently?')"
                                            class="px-6 py-3 rounded-lg text-white font-semibold
                                            bg-gradient-to-r from-red-600 to-black
                                            hover:from-red-700 hover:to-gray-900 transition">
                                            Delete Account
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>