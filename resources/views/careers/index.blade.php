<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Careers - {{ config('app.name') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-50">
    <!-- Header -->
    <header class="bg-white shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <div class="flex justify-between items-center">
                <a href="{{ route('careers.index') }}" class="text-2xl font-bold text-blue-600">
                    {{ config('app.name') }}
                </a>
                <nav class="flex space-x-6">
                    <a href="{{ route('careers.index') }}" class="text-gray-600 hover:text-gray-900">Jobs</a>
                    <a href="#" class="text-gray-600 hover:text-gray-900">About Us</a>
                </nav>
            </div>
        </div>
    </header>

    <!-- Hero Section -->
    <div class="bg-gradient-to-r from-blue-600 to-blue-700 py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl font-bold text-white mb-4">Join Our Team</h1>
            <p class="text-xl text-blue-100">Discover exciting career opportunities and grow with us</p>
        </div>
    </div>

    <!-- Job Listings -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Open Positions</h2>
        
        <div class="space-y-4">
            @forelse($jobs as $job)
                <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition-shadow">
                    <div class="flex justify-between items-start">
                        <div>
                            <h3 class="text-xl font-semibold text-gray-900">{{ $job->title }}</h3>
                            <div class="flex items-center space-x-4 mt-2 text-sm text-gray-500">
                                <span>{{ $job->department?->name ?? 'N/A' }}</span>
                                <span>•</span>
                                <span>{{ $job->location }}</span>
                                <span>•</span>
                                <span>{{ $job->type_label }}</span>
                            </div>
                        </div>
                        <a href="{{ route('careers.show', $job) }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                            Apply Now
                        </a>
                    </div>
                    <div class="mt-4 flex items-center space-x-4 text-sm text-gray-500">
                        <span>Posted: {{ $job->posted_date->format('M d, Y') }}</span>
                        @if($job->closing_date)
                            <span>•</span>
                            <span>Closes: {{ $job->closing_date->format('M d, Y') }}</span>
                        @endif
                    </div>
                </div>
            @empty
                <div class="text-center py-12">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">No jobs available</h3>
                    <p class="mt-1 text-sm text-gray-500">Check back later for new opportunities.</p>
                </div>
            @endforelse
        </div>

        @if($jobs->hasPages())
        <div class="mt-8">
            {{ $jobs->links() }}
        </div>
        @endif
    </div>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-8 mt-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <p>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>
