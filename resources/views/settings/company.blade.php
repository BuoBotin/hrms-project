@extends('layouts.app')

@section('title', 'Company Settings - HRMS')
@section('page-title', 'Company Settings')

@section('content')
<div class="space-y-6">
    <!-- Company Profile -->
    <x-card>
        <x-slot name="header">
            <h3 class="text-lg font-semibold text-gray-800">Company Profile</h3>
        </x-slot>
        <form action="{{ route('settings.company.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            
            <div class="flex items-center space-x-6">
                @if($settings['company_logo'])
                    <img src="{{ asset('storage/' . $settings['company_logo']) }}" alt="Company Logo" class="w-24 h-24 object-contain border rounded-lg">
                @else
                    <div class="w-24 h-24 bg-gray-100 rounded-lg flex items-center justify-center">
                        <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                    </div>
                @endif
                <div>
                    <x-label for="company_logo">Company Logo</x-label>
                    <input type="file" name="company_logo" id="company_logo" class="mt-1" accept="image/*">
                    <p class="text-sm text-gray-500">PNG, JPG up to 2MB</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <x-label for="company_name" required>Company Name</x-label>
                    <x-input type="text" name="company_name" id="company_name" :value="$settings['company_name']" required />
                </div>
                <div>
                    <x-label for="company_email">Email</x-label>
                    <x-input type="email" name="company_email" id="company_email" :value="$settings['company_email']" icon="email" />
                </div>
                <div>
                    <x-label for="company_phone">Phone</x-label>
                    <x-input type="text" name="company_phone" id="company_phone" :value="$settings['company_phone']" icon="phone" />
                </div>
                <div>
                    <x-label for="company_website">Website</x-label>
                    <x-input type="url" name="company_website" id="company_website" :value="$settings['company_website']" />
                </div>
                <div class="md:col-span-2">
                    <x-label for="company_address">Address</x-label>
                    <textarea name="company_address" id="company_address" rows="3" class="w-full rounded-lg border-gray-300">{{ $settings['company_address'] }}</textarea>
                </div>
                <div>
                    <x-label for="tax_id">Tax ID</x-label>
                    <x-input type="text" name="tax_id" id="tax_id" :value="$settings['tax_id']" />
                </div>
                <div>
                    <x-label for="currency">Currency</x-label>
                    <x-input type="text" name="currency" id="currency" :value="$settings['currency']" placeholder="USD" />
                </div>
            </div>

            <div class="flex justify-end">
                <x-button type="submit">Save Changes</x-button>
            </div>
        </form>
    </x-card>

    <!-- Quick Links -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <a href="{{ route('settings.leave-types') }}" class="block p-6 bg-white rounded-lg shadow hover:shadow-lg transition-shadow">
            <div class="flex items-center">
                <div class="p-3 bg-blue-100 rounded-lg">
                    <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                </div>
                <div class="ml-4">
                    <h4 class="text-lg font-semibold text-gray-800">Leave Types</h4>
                    <p class="text-sm text-gray-500">Manage leave policies</p>
                </div>
            </div>
        </a>

        <a href="{{ route('settings.holidays') }}" class="block p-6 bg-white rounded-lg shadow hover:shadow-lg transition-shadow">
            <div class="flex items-center">
                <div class="p-3 bg-green-100 rounded-lg">
                    <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div class="ml-4">
                    <h4 class="text-lg font-semibold text-gray-800">Holidays</h4>
                    <p class="text-sm text-gray-500">Manage company holidays</p>
                </div>
            </div>
        </a>

        <a href="{{ route('settings.departments') }}" class="block p-6 bg-white rounded-lg shadow hover:shadow-lg transition-shadow">
            <div class="flex items-center">
                <div class="p-3 bg-purple-100 rounded-lg">
                    <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                </div>
                <div class="ml-4">
                    <h4 class="text-lg font-semibold text-gray-800">Departments</h4>
                    <p class="text-sm text-gray-500">Manage departments</p>
                </div>
            </div>
        </a>
    </div>
</div>
@endsection
