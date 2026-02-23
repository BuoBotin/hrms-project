<?php

namespace App\View\Components;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class Modal extends Component
{
    /**
     * Create a new component instance.
     */
    public function __construct(
        public ?string $title = null,
        public string $size = 'md',
        public bool $showClose = true,
        public ?string $name = 'modal'
    ) {}

    /**
     * Get the view / contents that represent the component.
     */
    public function render(): View|Closure|string
    {
        return <<<'blade'
            @php
                $sizeClasses = [
                    'sm' => 'max-w-md',
                    'md' => 'max-w-lg',
                    'lg' => 'max-w-2xl',
                    'xl' => 'max-w-4xl',
                    'full' => 'max-w-7xl',
                ][$size];
            @endphp

            <div 
                x-data="{ show: false }"
                x-on:{{ $name }}-open.window="show = true"
                x-on:{{ $name }}-close.window="show = false"
                x-on:keydown.escape.window="show = false"
                x-show="show"
                class="relative z-50"
                style="display: none;"
                aria-labelledby="modal-title" 
                role="dialog" 
                aria-modal="true"
            >
                <div 
                    x-show="show"
                    x-transition:enter="ease-out duration-300"
                    x-transition:enter-start="opacity-0"
                    x-transition:enter-end="opacity-100"
                    x-transition:leave="ease-in duration-200"
                    x-transition:leave-start="opacity-100"
                    x-transition:leave-end="opacity-0"
                    class="fixed inset-0 bg-gray-900 bg-opacity-75 transition-opacity"
                ></div>

                <div class="fixed inset-0 z-10 w-screen overflow-y-auto">
                    <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
                        <div 
                            x-show="show"
                            x-transition:enter="ease-out duration-300"
                            x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                            x-transition:enter-end="opacity-100 sm:scale-100"
                            x-transition:leave="ease-in duration-200"
                            x-transition:leave-start="opacity-100 sm:scale-100"
                            x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                            class="relative transform overflow-hidden rounded-lg bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full {{ $sizeClasses }}"
                        >
                            @if($title || $showClose)
                                <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200">
                                    @if($title)
                                        <h3 class="text-lg font-semibold text-gray-900" id="modal-title">{{ $title }}</h3>
                                    @endif
                                    @if($showClose)
                                        <button 
                                            type="button" 
                                            x-on:click="show = false"
                                            class="text-gray-400 hover:text-gray-500"
                                        >
                                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                            </svg>
                                        </button>
                                    @endif
                                </div>
                            @endif

                            <div class="px-6 py-4">
                                {{ $slot }}
                            </div>

                            @if($footer ?? null)
                                <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
                                    {{ $footer }}
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        blade;
    }
}
