@extends('layouts.app')

@section('title', 'Edit Appraisal')
@section('page-title', 'Edit Appraisal')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div>
        <a href="{{ route('performance.appraisals.show', $appraisal) }}" class="text-blue-600 hover:text-blue-700">
            ← Back to Appraisal Details
        </a>
    </div>

    <x-card>
        <form action="{{ route('performance.appraisals.update', $appraisal) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <x-label>Employee</x-label>
                    <p class="text-gray-900">{{ $appraisal->employee->user->name }}</p>
                </div>
                <div>
                    <x-label>Type</x-label>
                    <p class="text-gray-900">{{ ucfirst(str_replace('_', ' ', $appraisal->type)) }}</p>
                </div>
            </div>

            <div class="border-t pt-4">
                <h4 class="font-semibold text-gray-900 mb-4">Performance Items</h4>
                <div id="items-container" class="space-y-4">
                    @foreach(old('items', $appraisal->items->toArray()) as $index => $item)
                        <div class="item-row grid grid-cols-12 gap-4 items-end border rounded-lg p-4 bg-gray-50">
                            <input type="hidden" name="items[{{ $index }}][id]" value="{{ $item['id'] ?? '' }}">
                            <div class="col-span-3">
                                <x-label>Category</x-label>
                                <input type="text" name="items[{{ $index }}][category]" value="{{ $item['category'] ?? '' }}" class="w-full rounded-lg border-gray-300" required>
                            </div>
                            <div class="col-span-4">
                                <x-label>Description</x-label>
                                <input type="text" name="items[{{ $index }}][description]" value="{{ $item['description'] ?? '' }}" class="w-full rounded-lg border-gray-300">
                            </div>
                            <div class="col-span-2">
                                <x-label>Rating (0-5)</x-label>
                                <input type="number" name="items[{{ $index }}][rating]" value="{{ $item['rating'] ?? '' }}" min="0" max="5" step="0.1" class="w-full rounded-lg border-gray-300" required>
                            </div>
                            <div class="col-span-2">
                                <x-label>Weight</x-label>
                                <input type="number" name="items[{{ $index }}][weight]" value="{{ $item['weight'] ?? 1 }}" min="1" class="w-full rounded-lg border-gray-300">
                            </div>
                            <div class="col-span-1">
                                <button type="button" onclick="this.closest('.item-row').remove()" class="px-3 py-2 text-red-600 hover:bg-red-50 rounded-lg">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
                <button type="button" onclick="addItem()" class="mt-4 px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200">
                    + Add Item
                </button>
            </div>

            <div class="border-t pt-4">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <x-label for="strengths">Strengths</x-label>
                        <textarea name="strengths" id="strengths" rows="3" class="w-full rounded-lg border-gray-300">{{ old('strengths', $appraisal->strengths) }}</textarea>
                    </div>
                    <div>
                        <x-label for="areas_for_improvement">Areas for Improvement</x-label>
                        <textarea name="areas_for_improvement" id="areas_for_improvement" rows="3" class="w-full rounded-lg border-gray-300">{{ old('areas_for_improvement', $appraisal->areas_for_improvement) }}</textarea>
                    </div>
                </div>
            </div>

            <div>
                <x-label for="comments">Additional Comments</x-label>
                <textarea name="comments" id="comments" rows="3" class="w-full rounded-lg border-gray-300">{{ old('comments', $appraisal->comments) }}</textarea>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t">
                <a href="{{ route('performance.appraisals.show', $appraisal) }}" class="px-4 py-2 border rounded-lg hover:bg-gray-50">Cancel</a>
                <x-button type="submit">Update Appraisal</x-button>
            </div>
        </form>
    </x-card>
</div>

<script>
let itemIndex = {{ count(old('items', $appraisal->items->toArray())) }};

function addItem() {
    const container = document.getElementById('items-container');
    const html = `
        <div class="item-row grid grid-cols-12 gap-4 items-end border rounded-lg p-4 bg-gray-50">
            <input type="hidden" name="items[${itemIndex}][id]" value="">
            <div class="col-span-3">
                <x-label>Category</x-label>
                <input type="text" name="items[${itemIndex}][category]" class="w-full rounded-lg border-gray-300" required>
            </div>
            <div class="col-span-4">
                <x-label>Description</x-label>
                <input type="text" name="items[${itemIndex}][description]" class="w-full rounded-lg border-gray-300">
            </div>
            <div class="col-span-2">
                <x-label>Rating (0-5)</x-label>
                <input type="number" name="items[${itemIndex}][rating]" min="0" max="5" step="0.1" class="w-full rounded-lg border-gray-300" required>
            </div>
            <div class="col-span-2">
                <x-label>Weight</x-label>
                <input type="number" name="items[${itemIndex}][weight]" value="1" min="1" class="w-full rounded-lg border-gray-300">
            </div>
            <div class="col-span-1">
                <button type="button" onclick="this.closest('.item-row').remove()" class="px-3 py-2 text-red-600 hover:bg-red-50 rounded-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                </button>
            </div>
        </div>
    `;
    container.insertAdjacentHTML('beforeend', html);
    itemIndex++;
}
</script>
@endsection
