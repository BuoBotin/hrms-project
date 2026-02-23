<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Card extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct(
        public bool $hover = false,
        public bool $padding = true,
        public ?string $headerClass = null,
        public ?string $bodyClass = null,
        public ?string $footerClass = null
    ) {}

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return <<<'blade'
            <div {{ $attributes->merge(['class' => 'bg-white rounded-lg shadow' . ($hover ? ' hover:shadow-lg transition-shadow' : '')]) }}>
                @if($header ?? null)
                    <div class="px-6 py-4 border-b border-gray-200 {{ $headerClass }}">
                        {{ $header }}
                    </div>
                @endif
                
                <div class="{{ $padding ? 'p-6' : '' }} {{ $bodyClass }}">
                    {{ $slot }}
                </div>
                
                @if($footer ?? null)
                    <div class="px-6 py-4 border-t border-gray-200 bg-gray-50 {{ $footerClass }}">
                        {{ $footer }}
                    </div>
                @endif
            </div>
        blade;
    }
}
