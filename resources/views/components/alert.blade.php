@props(['type' => 'info']) <!-- info, success, danger, warning -->

@php
    $colors = [
        'info' => 'bg-[#e8f4ff] text-[#3388ff] border-[#c9e5ff]',
        'success' => 'bg-[#e8f8e8] text-[#1a9850] border-[#d4f1d4]',
        'danger' => 'bg-[#ffe8e8] text-[#d73027] border-[#ffccc9]',
        'warning' => 'bg-[#fff8e8] text-[#fc8d59] border-[#ffe8b6]',
    ];
    
    $icons = [
        'info' => 'ℹ️',
        'success' => '✓',
        'danger' => '⚠️',
        'warning' => '⚡',
    ];
@endphp

<div class="border-l-4 rounded p-4 {{ $colors[$type] ?? $colors['info'] }}">
    <div class="flex gap-3">
        <span class="text-xl">{{ $icons[$type] }}</span>
        <div>{{ $slot }}</div>
    </div>
</div>