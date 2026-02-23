@extends('layouts.app')

@section('title', 'Profile Settings')
@section('page-title', 'Profile Settings')

@section('content')
<div class="max-w-4xl mx-auto space-y-6" x-data="{ 
    activeTab: 'profile',
    previewUrl: '{{ auth()->user()->profile_picture_url ?? null }}',
    showPasswordForm: false
}">
    <!-- Success Messages -->
    @if (session('status') === 'profile-updated')
        <x-alert type="success" :dismissible="true">
            Profile updated successfully!
        </x-alert>
    @endif

    @if (session('status') === 'password-updated')
        <x-alert type="success" :dismissible="true">
            Password updated successfully!
        </x-alert>
    @endif

    <!-- Tabs Navigation -->
    <div class="border-b border-gray-200">
        <nav class="flex -mb-px overflow-x-auto">
            <button @click="activeTab = 'profile'" 
                    :class="activeTab === 'profile' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                    class="whitespace-nowrap py-4 px-4 border-b-2 font-medium text-sm transition-colors">
                Profile Information
            </button>
            <button @click="activeTab = 'password'" 
                    :class="activeTab === 'password' ? 'border-blue-500 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'"
                    class="whitespace-nowrap py-4 px-4 border-b-2 font-medium text-sm transition-colors">
                Change Password
            </button>
        </nav>
    </div>

    <!-- Profile Information Tab -->
    <div x-show="activeTab === 'profile'" class="space-y-6">
        <x-card>
            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PATCH')

                <!-- Profile Picture -->
                <div class="flex items-center space-x-6">
                    <div class="relative">
                        <div class="w-24 h-24 rounded-full bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center text-white text-3xl font-bold overflow-hidden">
                            @if(auth()->user()->profile_picture)
                                <img src="{{ auth()->user()->profile_picture_url }}" alt="Profile" class="w-full h-full object-cover">
                            @else
                                {{ auth()->user()->initials }}
                            @endif
                        </div>
                        <label for="profile_picture" class="absolute bottom-0 right-0 bg-blue-600 text-white rounded-full p-1.5 cursor-pointer hover:bg-blue-700">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                            </svg>
                            <input type="file" name="profile_picture" id="profile_picture" class="hidden" accept="image/*" onchange="previewImage(this)">
                        </label>
                    </div>
                    <div>
                        <h3 class="text-lg font-medium text-gray-900">Profile Picture</h3>
                        <p class="text-sm text-gray-500">JPG, GIF or PNG. Max size 2MB.</p>
                        @error('profile_picture')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Name -->
                    <div class="md:col-span-2">
                        <x-label for="name" required>Full Name</x-label>
                        <x-input 
                            type="text" 
                            name="name" 
                            id="name" 
                            :value="old('name', auth()->user()->name)" 
                            required 
                            icon="user"
                        />
                        @error('name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div>
                        <x-label for="email" required>Email Address</x-label>
                        <x-input 
                            type="email" 
                            name="email" 
                            id="email" 
                            :value="old('email', auth()->user()->email)" 
                            required 
                            icon="email"
                        />
                        @error('email')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Phone -->
                    <div>
                        <x-label for="phone">Phone Number</x-label>
                        <x-input 
                            type="text" 
                            name="phone" 
                            id="phone" 
                            :value="old('phone', auth()->user()->phone)" 
                            icon="phone"
                        />
                        @error('phone')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Date of Birth -->
                    <div>
                        <x-label for="date_of_birth">Date of Birth</x-label>
                        <x-input 
                            type="date" 
                            name="date_of_birth" 
                            id="date_of_birth" 
                            :value="old('date_of_birth', auth()->user()->date_of_birth?->format('Y-m-d'))"
                        />
                        @error('date_of_birth')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Role (Read-only) -->
                    <div>
                        <x-label for="role">Role</x-label>
                        <div class="mt-1 px-4 py-2 bg-gray-50 border border-gray-300 rounded-lg text-gray-700">
                            {{ ucfirst(str_replace('_', ' ', auth()->user()->role)) }}
                        </div>
                    </div>
                </div>

                <!-- Address -->
                <div>
                    <x-label for="address">Address</x-label>
                    <textarea 
                        name="address" 
                        id="address" 
                        rows="3" 
                        class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                    >{{ old('address', auth()->user()->address) }}</textarea>
                    @error('address')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex justify-end gap-3 pt-4 border-t">
                    <button type="reset" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
                        Reset
                    </button>
                    <x-button type="submit">Save Changes</x-button>
                </div>
            </form>
        </x-card>
    </div>

    <!-- Change Password Tab -->
    <div x-show="activeTab === 'password'" class="space-y-6">
        <x-card>
            <form action="{{ route('profile.password') }}" method="POST" class="space-y-6">
                @csrf
                @method('PUT')

                <div class="space-y-4">
                    <!-- Current Password -->
                    <div>
                        <x-label for="current_password" required>Current Password</x-label>
                        <x-input 
                            type="password" 
                            name="current_password" 
                            id="current_password" 
                            required 
                            icon="lock"
                        />
                        @error('current_password')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- New Password -->
                    <div>
                        <x-label for="password" required>New Password</x-label>
                        <x-input 
                            type="password" 
                            name="password" 
                            id="password" 
                            required 
                            icon="lock"
                        />
                        <p class="mt-1 text-sm text-gray-500">Minimum 8 characters</p>
                        @error('password')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Confirm Password -->
                    <div>
                        <x-label for="password_confirmation" required>Confirm Password</x-label>
                        <x-input 
                            type="password" 
                            name="password_confirmation" 
                            id="password_confirmation" 
                            required 
                            icon="lock"
                        />
                        @error('password_confirmation')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="flex justify-end gap-3 pt-4 border-t">
                    <button type="button" @click="showPasswordForm = false" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50">
                        Cancel
                    </button>
                    <x-button type="submit" variant="primary">Update Password</x-button>
                </div>
            </form>
        </x-card>

        <!-- Security Tips -->
        <x-card>
            <x-slot name="header">
                <h3 class="text-lg font-semibold text-gray-800">Security Tips</h3>
            </x-slot>
            <ul class="space-y-2 text-sm text-gray-600">
                <li class="flex items-start">
                    <svg class="w-5 h-5 text-green-500 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    Use at least 8 characters
                </li>
                <li class="flex items-start">
                    <svg class="w-5 h-5 text-green-500 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    Include a mix of letters, numbers, and symbols
                </li>
                <li class="flex items-start">
                    <svg class="w-5 h-5 text-green-500 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    Avoid using common passwords or personal information
                </li>
                <li class="flex items-start">
                    <svg class="w-5 h-5 text-green-500 mr-2 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                    </svg>
                    Change your password regularly
                </li>
            </ul>
        </x-card>
    </div>
</div>

@push('scripts')
<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.querySelector('[name="profile_picture"]')?.parentElement?.previousElementSibling?.querySelector('img')?.setAttribute('src', e.target.result);
        }
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush
@endsection
