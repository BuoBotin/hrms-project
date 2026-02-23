<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Illuminate\View\Component;

class Select extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct(
        public array|Collection $options = [],
        public ?string $placeholder = null,
        public bool $error = false,
        public ?string $errorText = null,
        public bool $disabled = false,
        public bool $searchable = false
    ) {
        // Convert Collection to array if needed
        if ($options instanceof Collection) {
            $this->options = $options->toArray();
        }
    }

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return <<<'blade'
            <div class="w-full">
                <select 
                    {{ $attributes->merge([
                        'class' => 'w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 disabled:bg-gray-100 disabled:cursor-not-allowed' .
                            ($error ? ' border-red-500 focus:border-red-500 focus:ring-red-500' : '')
                    ]) }}
                    {{ $disabled ? 'disabled' : '' }}
                >
                    @if($placeholder)
                        <option value="">{{ $placeholder }}</option>
                    @endif
                    @foreach($options as $value => $label)
                        <option value="{{ $value }}">{{ $label }}</option>
                    @endforeach
                    @if(!$options || count($options) === 0)
                        {{ $slot }}
                    @endif
                </select>
                
                @if($errorText)
                    <p class="mt-1 text-sm text-red-600">{{ $errorText }}</p>
                @endif
            </div>
        blade;
    }
}
