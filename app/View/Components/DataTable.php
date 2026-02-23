<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class DataTable extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct(
        public array $columns = [],
        public $items = null,
        public bool $striped = true,
        public bool $hoverable = true,
        public ?string $emptyMessage = null,
        public bool $pagination = false,
        public $paginator = null
    ) {}

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return <<<'blade'
            <div class="overflow-hidden rounded-lg border border-gray-200">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                @foreach($columns as $column)
                                    <th 
                                        scope="col" 
                                        class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                                        @if(isset($column['width'])) style="width: {{ $column['width'] }}" @endif
                                    >
                                        {{ $column['label'] ?? $column }}
                                    </th>
                                @endforeach
                                @if($actions ?? null)
                                    <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                        Actions
                                    </th>
                                @endif
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse($items ?? [] as $item)
                                <tr class="{{ $striped ? 'even:bg-gray-50' : '' }} {{ $hoverable ? 'hover:bg-gray-50' : '' }}">
                                    @foreach($columns as $key => $column)
                                        @php
                                            $field = is_string($key) ? $key : (is_array($column) ? ($column['field'] ?? $column['label']) : $column);
                                        @endphp
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                            @if(isset($column['render']))
                                                {{ $column['render']($item) }}
                                            @elseif(is_object($item) && method_exists($item, 'getAttribute'))
                                                {{ $item->getAttribute($field) }}
                                            @elseif(is_array($item))
                                                {{ $item[$field] ?? '' }}
                                            @else
                                                {{ is_object($item) ? ($item->$field ?? '') : '' }}
                                            @endif
                                        </td>
                                    @endforeach
                                    @if($actions ?? null)
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                            {{ $actions($item) }}
                                        </td>
                                    @endif
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ count($columns) + (isset($actions) ? 1 : 0) }}" class="px-6 py-12 text-center text-gray-500">
                                        {{ $emptyMessage ?? 'No data available' }}
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                @if($pagination && $paginator)
                    <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
                        {{ $paginator->links() }}
                    </div>
                @endif
            </div>
        blade;
    }
}
