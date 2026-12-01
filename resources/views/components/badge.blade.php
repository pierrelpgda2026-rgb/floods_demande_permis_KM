@props(['type' => 'default']) <!-- default, success, danger, warning, info -->

@php
    $colors = [
        'default' => 'bg-[#f5f5f5] text-[#333]',
        'success' => 'bg-[#e8f8e8] text-[#1a9850]',
        'danger' => 'bg-[#ffe8e8] text-[#d73027]',
        'warning' => 'bg-[#fff8e8] text-[#fc8d59]',
        'info' => 'bg-[#e8f4ff] text-[#3388ff]',
    ];
@endphp

<span class="inline-block px-3 py-1 rounded-full text-xs font-semibold {{ $colors[$type] ?? $colors['default'] }}">
    {{ $slot }}
</span>