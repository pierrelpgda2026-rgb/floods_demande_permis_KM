@props([
    'variant' => 'primary', // primary, success, danger, warning, secondary
    'size' => 'md', // sm, md, lg
    'disabled' => false,
    'type' => 'button',
    'href' => null,
])

@php
    $baseClass = 'inline-flex items-center justify-center font-semibold rounded transition-colors duration-300 cursor-pointer';
    
    $sizeClass = match($size) {
        'sm' => 'px-3 py-1.5 text-xs',
        'lg' => 'px-6 py-3 text-lg',
        default => 'px-4 py-2 text-base',
    };
    
    $variantClass = match($variant) {
        'primary' => 'bg-[#3388ff] text-white hover:bg-[#1e5aa8] active:bg-[#0a2c5e]',
        'success' => 'bg-[#1a9850] text-white hover:bg-[#157a3f] active:bg-[#0f5632]',
        'danger' => 'bg-[#d73027] text-white hover:bg-[#b8220a] active:bg-[#8b1a06]',
        'warning' => 'bg-[#fc8d59] text-white hover:bg-[#e67e50] active:bg-[#d46f47]',
        'secondary' => 'bg-[#f5f5f5] text-[#333] hover:bg-[#e8e8e8] active:bg-[#ddd]',
    };
    
    $disabledClass = $disabled ? 'opacity-50 cursor-not-allowed hover:bg-current' : '';
    $class = trim($baseClass . ' ' . $sizeClass . ' ' . $variantClass . ' ' . $disabledClass . ' ' . $attributes->get('class', ''));
@endphp

@if($href)
    <a href="{{ $href }}" {{ $attributes->except('class') }} class="{{ $class }}" {{ $disabled ? 'aria-disabled=true' : '' }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->except('class') }} {{ $disabled ? 'disabled' : '' }} class="{{ $class }}">
        {{ $slot }}
    </button>
@endif