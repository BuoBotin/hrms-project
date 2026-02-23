<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Apply - {{ $job->title }} - {{ config('app.name') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-50">
    <div class="min-h-screen py-12">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Back Link -->
            <a href="{{ route('careers.show', $job) }}" class="inline-flex items-center text-blue-600 hover:text-blue-800 mb-6">
                <svg class="w-5 h-5 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                </svg>
                Back to Job Details
            </a>

            <!-- Header -->
            <div class="bg-white rounded-lg shadow p-6 mb-6">
                <h1 class="text-2xl font-bold text-gray-900">{{ $job->title }}</h1>
                <div class="flex items-center space-x-4 mt-2 text-sm text-gray-500">
                    <span>{{ $job->department?->name ?? 'N/A' }}</span>
                    <span>•</span>
                    <span>{{ $job->location }}</span>
                    <span>•</span>
                    <span>{{ $job->type_label }}</span>
                </div>
            </div>

            <!-- Application Form -->
            <x-card>
                <form action="{{ route('careers.submit', $job) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <x-label for="name" required>Full Name</x-label>
                            <x-input type="text" name="name" id="name" :value="old('name')" required />
                        </div>

                        <div>
                            <x-label for="email" required>Email</x-label>
                            <x-input type="email" name="email" id="email" :value="old('email')" required icon="email" />
                        </div>

                        <div>
                            <x-label for="phone">Phone</x-label>
                            <x-input type="text" name="phone" id="phone" :value="old('phone')" icon="phone" />
                        </div>

                        <div>
                            <x-label for="linkedin_url">LinkedIn Profile</x-label>
                            <x-input type="url" name="linkedin_url" id="linkedin_url" :value="old('linkedin_url')" placeholder="https://linkedin.com/in/yourprofile" />
                        </div>
                    </div>

                    <div>
                        <x-label for="portfolio_url">Portfolio/Website</x-label>
                        <x-input type="url" name="portfolio_url" id="portfolio_url" :value="old('portfolio_url')" placeholder="https://yourportfolio.com" />
                    </div>

                    <div>
                        <x-label for="resume" required>Resume/CV</x-label>
                        <input type="file" name="resume" id="resume" required accept=".pdf,.doc,.docx" class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500" />
                        <p class="mt-1 text-sm text-gray-500">PDF, DOC, or DOCX (max 5MB)</p>
                    </div>

                    <div>
                        <x-label for="cover_letter">Cover Letter</x-label>
                        <textarea name="cover_letter" id="cover_letter" rows="6" class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500" placeholder="Tell us why you're interested in this position...">{{ old('cover_letter') }}</textarea>
                    </div>

                    <div class="flex items-start">
                        <input type="checkbox" name="terms" id="terms" required class="rounded border-gray-300 text-blue-600 focus:ring-blue-500" />
                        <label for="terms" class="ml-2 text-sm text-gray-600">
                            I confirm that the information provided is accurate and I agree to the processing of my personal data.
                        </label>
                    </div>

                    <div class="flex justify-end gap-3 pt-4 border-t">
                        <a href="{{ route('careers.show', $job) }}" class="px-4 py-2 border rounded-lg hover:bg-gray-50">Cancel</a>
                        <x-button type="submit">Submit Application</x-button>
                    </div>
                </form>
            </x-card>
        </div>
    </div>
</body>
</html>
