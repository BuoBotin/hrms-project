<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Badge extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct(
        public string $color = 'gray',
        public string $size = 'md',
        public bool $dot = false
    ) {}

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return <<<'blade'
            @php
                $colorClasses = [
                    'gray' => 'bg-gray-100 text-gray-800',
                    'red' => 'bg-red-100 text-red-800',
                    'yellow' => 'bg-yellow-100 text-yellow-800',
                    'green' => 'bg-green-100 text-green-800',
                    'blue' => 'bg-blue-100 text-blue-800',
                    'indigo' => 'bg-indigo-100 text-indigo-800',
                    'purple' => 'bg-purple-100 text-purple-800',
                    'pink' => 'bg-pink-100 text-pink-800',
                ][$color] ?? 'bg-gray-100 text-gray-800';

                $sizeClasses = [
                    'sm' => 'px-2 py-0.5 text-xs',
                    'md' => 'px-2.5 py-0.5 text-sm',
                    'lg' => 'px-3 py-1 text-base',
                ][$size] ?? 'px-2.5 py-0.5 text-sm';
            @endphp

            <span class="inline-flex items-center gap-1.5 rounded-full font-medium {{ $colorClasses }} {{ $sizeClasses }}">
                @if($dot)
                    <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                @endif
                {{ $slot }}
            </span>
        blade;
    }
}
