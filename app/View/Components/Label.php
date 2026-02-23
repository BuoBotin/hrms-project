<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Label extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct(
        public bool $required = false,
        public ?string $for = null
    ) {}

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return <<<'blade'
            <label 
                for="{{ $for }}" 
                {{ $attributes->merge(['class' => 'block text-sm font-medium text-gray-700 mb-1']) }}
            >
                {{ $slot }}
                @if($required)
                    <span class="text-red-500 ml-1">*</span>
                @endif
            </label>
        blade;
    }
}
