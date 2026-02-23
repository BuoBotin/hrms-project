@extends('layouts.app')

@section('title', 'Create Appraisal')
@section('page-title', 'Create Performance Appraisal')

@section('content')
<div class="max-w-4xl mx-auto space-y-6" x-data="{ 
    items: [],
    addItem() {
        this.items.push({ category: '', description: '', rating: 3, weight: 1 });
    },
    removeItem(index) {
        this.items.splice(index, 1);
    },
    categories: [
        'Technical Skills',
        'Communication',
        'Teamwork',
        'Leadership',
        'Problem Solving',
        'Time Management',
        'Quality of Work',
        'Initiative',
        'Adaptability',
        'Customer Service'
    ]
}">
    <!-- Initial items from old input -->
    <template x-if="{{ old('items') ? 'true' : 'false' }}">
        @foreach(old('items', []) as $oldItem)
            <script>items.push(@json($oldItem))</script>
        @endforeach
    </template>

    <x-card>
        <form action="{{ route('performance.appraisals.store') }}" method="POST" class="space-y-6">
            @csrf
            
            <!-- Basic Info -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <x-label for="employee_id" required>Employee</x-label>
                    <x-select 
                        name="employee_id" 
                        id="employee_id"
                        :options="$employees->pluck('user.name', 'id')"
                        :value="old('employee_id')"
                        required
                        placeholder="Select employee..."
                    />
                </div>

                <div>
                    <x-label for="type" required>Appraisal Type</x-label>
                    <x-select 
                        name="type" 
                        id="type"
                        :options="[
                            'probation' => 'Probation Review',
                            'annual' => 'Annual Review',
                            'mid_year' => 'Mid-Year Review',
                            'project' => 'Project Review'
                        ]"
                        :value="old('type', 'annual')"
                        required
                    />
                </div>

                <div>
                    <x-label for="review_period_start" required>Review Period Start</x-label>
                    <x-input 
                        type="date" 
                        name="review_period_start" 
                        id="review_period_start"
                        :value="old('review_period_start')"
                        required
                    />
                </div>

                <div>
                    <x-label for="review_period_end" required>Review Period End</x-label>
                    <x-input 
                        type="date" 
                        name="review_period_end" 
                        id="review_period_end"
                        :value="old('review_period_end')"
                        required
                    />
                </div>
            </div>

            <!-- Appraisal Items -->
            <div class="border-t pt-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-semibold text-gray-800">Performance Criteria</h3>
                    <button type="button" @click="addItem()" class="px-3 py-1.5 bg-blue-600 text-white text-sm rounded-lg hover:bg-blue-700">
                        + Add Criteria
                    </button>
                </div>

                <div class="space-y-4">
                    <template x-for="(item, index) in items" :key="index">
                        <div class="p-4 bg-gray-50 rounded-lg border border-gray-200">
                            <div class="flex justify-between items-start mb-3">
                                <h4 class="font-medium text-gray-800">Criteria #<span x-text="index + 1"></span></h4>
                                <button type="button" @click="removeItem(index)" class="text-red-600 hover:text-red-900 text-sm">
                                    Remove
                                </button>
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Category</label>
                                    <select 
                                        :name="'items[' + index + '][category]'"
                                        class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                                        required
                                    >
                                        <option value="">Select category...</option>
                                        <template x-for="cat in categories" :key="cat">
                                            <option :value="cat" x-text="cat"></option>
                                        </template>
                                    </select>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Rating (0-5)</label>
                                    <input 
                                        type="number" 
                                        :name="'items[' + index + '][rating]'"
                                        step="0.01"
                                        min="0"
                                        max="5"
                                        value="3"
                                        class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                                        required
                                    />
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Weight</label>
                                    <input 
                                        type="number" 
                                        :name="'items[' + index + '][weight]'"
                                        min="1"
                                        max="10"
                                        value="1"
                                        class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                                    />
                                </div>
                            </div>
                            
                            <div class="mt-3">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Description/Comments</label>
                                <textarea 
                                    :name="'items[' + index + '][description]'"
                                    rows="2"
                                    class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                                    placeholder="Specific observations or comments..."
                                ></textarea>
                            </div>
                        </div>
                    </template>

                    <div x-show="items.length === 0" class="text-center py-8 text-gray-500">
                        <p>No criteria added yet. Click "Add Criteria" to start.</p>
                    </div>
                </div>
            </div>

            <!-- Overall Comments -->
            <div class="border-t pt-6 space-y-4">
                <div>
                    <x-label for="strengths">Strengths</x-label>
                    <textarea 
                        name="strengths" 
                        id="strengths" 
                        rows="3" 
                        class="w-full rounded-lg border-gray-300"
                        placeholder="Key strengths demonstrated by the employee..."
                    >{{ old('strengths') }}</textarea>
                </div>

                <div>
                    <x-label for="areas_for_improvement">Areas for Improvement</x-label>
                    <textarea 
                        name="areas_for_improvement" 
                        id="areas_for_improvement" 
                        rows="3" 
                        class="w-full rounded-lg border-gray-300"
                        placeholder="Areas where improvement is needed..."
                    >{{ old('areas_for_improvement') }}</textarea>
                </div>

                <div>
                    <x-label for="comments">Overall Comments</x-label>
                    <textarea 
                        name="comments" 
                        id="comments" 
                        rows="4" 
                        class="w-full rounded-lg border-gray-300"
                        placeholder="Overall assessment and recommendations..."
                    >{{ old('comments') }}</textarea>
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t">
                <a href="{{ route('performance.appraisals.index') }}" class="px-4 py-2 border rounded-lg hover:bg-gray-50">Save as Draft</a>
                <x-button type="submit">Create Appraisal</x-button>
            </div>
        </form>
    </x-card>
</div>
@endsection
