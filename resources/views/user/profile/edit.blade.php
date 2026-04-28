@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-white to-gray-50 py-10">
    <div class="max-w-4xl mx-auto px-4">

        <!-- HEADER -->
        <div class="mb-10 border-b pb-6 border-rose-200">
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-3xl font-bold bg-gradient-to-r from-red-600 to-rose-600 bg-clip-text text-transparent">
                        Profile Settings
                    </h1>
                    <p class="text-gray-600 mt-1">
                        Manage your account information
                    </p>
                </div>

                <div class="flex items-center gap-3 bg-white shadow-lg px-4 py-2 rounded-xl border border-rose-200">
                    <div class="w-10 h-10 flex items-center justify-center rounded-lg bg-gradient-to-br from-rose-500 to-gray-600 text-white font-bold">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-900">{{ $user->name }}</p>
                        <p class="text-xs text-gray-500">{{ $user->email }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">

            <!-- SIDEBAR -->
            <div class="bg-white shadow-lg rounded-xl border border-rose-200 p-6 lg:sticky lg:top-6 h-fit">
                <h3 class="font-semibold mb-4 text-rose-600 text-lg">Account Overview</h3>

                <div class="space-y-4 text-sm">
                    <div class="pb-4 border-b border-rose-100">
                        <p class="text-gray-500 text-xs uppercase tracking-wider mb-1">Member Since</p>
                        <p class="font-medium text-gray-900">
                            {{ $user->created_at->format('M d, Y') }}
                        </p>
                    </div>

                    <div class="pb-4 border-b border-rose-100">
                        <p class="text-gray-500 text-xs uppercase tracking-wider mb-1">Status</p>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800">
                            Active
                        </span>
                    </div>

                    <div>
                        <p class="text-gray-500 text-xs uppercase tracking-wider mb-1">Email Verification</p>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $user->email_verified_at ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">
                            {{ $user->email_verified_at ? 'Verified' : 'Pending' }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- MAIN CONTENT -->
            <div class="lg:col-span-2 space-y-8">

                <!-- PROFILE INFORMATION -->
                <div class="bg-white shadow-lg rounded-xl border border-rose-200 overflow-hidden">
                    <div class="p-6 bg-gradient-to-r from-white to-gray-50 border-b border-rose-200">
                        <h2 class="text-xl font-bold text-gray-900">
                            Profile Information
                        </h2>
                        <p class="text-sm text-gray-600 mt-1">Update your account details</p>
                    </div>

                    <div class="p-6">
                        <form method="POST" action="{{ route('user.profile.update') }}" class="space-y-6">
                            @csrf
                            @method('PATCH')

                            <!-- NAME -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Full Name
                                </label>
                                <input type="text" name="name"
                                    value="{{ old('name', $user->name) }}"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-3 
                                    focus:ring-2 focus:ring-rose-500 focus:border-rose-500
                                    @error('name') border-red-500 @enderror">
                                @error('name')
                                    <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- EMAIL -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Email Address
                                </label>
                                <input type="email" name="email"
                                    value="{{ old('email', $user->email) }}"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-3 
                                    focus:ring-2 focus:ring-rose-500 focus:border-rose-500
                                    @error('email') border-red-500 @enderror">
                                @error('email')
                                    <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                                @enderror
                            </div>

                            @if(session('status') === 'profile-updated')
                                <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-lg">
                                    <p class="text-emerald-700 text-sm font-medium">
                                        ✓ Profile updated successfully!
                                    </p>
                                </div>
                            @endif

                            <div class="text-right">
                                <button type="submit" class="px-6 py-3 rounded-lg text-white font-semibold
                                    bg-gradient-to-r from-red-600 to-black
                                    hover:from-red-700 hover:to-gray-900 transition-all duration-200
                                    shadow-md hover:shadow-lg">
                                    Save Changes
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- PASSWORD UPDATE -->
                <div class="bg-white shadow-lg rounded-xl border border-rose-200 overflow-hidden">
                    <div class="p-6 bg-gradient-to-r from-white to-gray-50 border-b border-rose-200">
                        <h2 class="text-xl font-bold text-black-900">
                            Update Password
                        </h2>
                        <p class="text-sm text-gray-600 mt-1">Change your password to keep your account secure</p>
                    </div>

                    <div class="p-6">
                        <form method="POST" action="{{ route('user.profile.update-password') }}" class="space-y-6">
                            @csrf
                            @method('PATCH')

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Current Password
                                </label>
                                <input type="password" name="current_password"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-3 
                                    focus:ring-2 focus:ring-rose-500 focus:border-rose-500
                                    @error('current_password') border-red-500 @enderror">
                                @error('current_password')
                                    <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    New Password
                                </label>
                                <input type="password" name="password"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-3 
                                    focus:ring-2 focus:ring-rose-500 focus:border-rose-500
                                    @error('password') border-red-500 @enderror">
                                @error('password')
                                    <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Confirm Password
                                </label>
                                <input type="password" name="password_confirmation"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-3 
                                    focus:ring-2 focus:ring-rose-500 focus:border-rose-500">
                            </div>

                            @if(session('status') === 'password-updated')
                                <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-lg">
                                    <p class="text-emerald-700 text-sm font-medium">
                                        ✓ Password updated successfully!
                                    </p>
                                </div>
                            @endif

                            <div class="text-right">
                                <button type="submit" class="px-6 py-3 rounded-lg text-white font-semibold
                                    bg-gradient-to-r from-red-600 to-black
                                    hover:from-red-700 hover:to-gray-900 transition-all duration-200
                                    shadow-md hover:shadow-lg">
                                    Update Password
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- DELETE ACCOUNT -->
                <div class="bg-white shadow-lg rounded-xl border border-red-300 overflow-hidden">
                    <div class="p-6 bg-gradient-to-r from-white to-gray-50 border-b border-red-300">
                        <h2 class="text-xl font-bold text-red-600">
                            Delete Account
                        </h2>
                        <p class="text-sm text-gray-600 mt-1">Permanently delete your account and all associated data</p>
                    </div>

                    <div class="p-6 space-y-4">
                        <p class="text-sm text-gray-600">
                            ⚠️ This action is <strong>permanent</strong> and cannot be undone. All your data, orders, and profile information will be deleted.
                        </p>

                        <form method="POST" action="{{ route('user.profile.destroy') }}" onsubmit="return confirm('Are you absolutely sure? This cannot be undone.');">
                            @csrf
                            @method('DELETE')

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    Confirm your password to delete account
                                </label>
                                <input type="password" name="password"
                                    placeholder="Enter your password"
                                    class="w-full border border-gray-300 rounded-lg px-4 py-3 
                                    focus:ring-2 focus:ring-red-500 focus:border-red-500
                                    @error('password') border-red-500 @enderror">
                                @error('password')
                                    <p class="text-red-600 text-sm mt-2">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="text-right mt-6">
                                <button type="submit" class="px-6 py-3 rounded-lg text-white font-semibold
                                    bg-gradient-to-r from-red-600 to-black
                                    hover:from-red-700 hover:to-gray-900 transition-all duration-200
                                    shadow-md hover:shadow-lg">
                                    Delete Account Permanently
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

            </div>
        </div>

    </div>
</div>
@endsection
