@extends('layouts.app')

@section('title', 'Application Submitted - Careers')
@section('page-title', 'Thank You!')

@section('content')
<div class="max-w-2xl mx-auto">
    <x-card>
        <div class="text-center py-8">
            <!-- Success Icon -->
            <div class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-6">
                <svg class="w-10 h-10 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
            </div>

            <h2 class="text-2xl font-bold text-gray-800 mb-2">Application Submitted!</h2>
            <p class="text-gray-600 mb-6">
                Thank you for applying to the <strong>{{ $job->title }}</strong> position.
            </p>

            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6">
                <p class="text-sm text-blue-800">
                    We have received your application and will review it shortly. 
                    If your qualifications match our requirements, we will contact you for the next steps.
                </p>
            </div>

            <div class="flex justify-center gap-4">
                <a href="{{ route('careers.index') }}" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    View Other Jobs
                </a>
                <a href="{{ route('careers.show', $job) }}" class="px-6 py-2 border rounded-lg hover:bg-gray-50">
                    Back to Job Posting
                </a>
            </div>
        </div>
    </x-card>
</div>
@endsection
