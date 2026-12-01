@props(['title' => null, 'badge' => null])

<div {{ $attributes->merge(['class' => 'bg-white rounded-lg border border-[#e8e8e8] shadow-sm hover:shadow-base transition-shadow duration-300 overflow-hidden']) }}>
    @if($title)
        <div class="px-6 py-4 border-b border-[#e8e8e8] flex justify-between items-center">
            <h3 class="text-lg font-semibold text-[#333]">{{ $title }}</h3>
            @if($badge)
                <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold bg-[#e8f4f8] text-[#3388ff]">
                    {{ $badge }}
                </span>
            @endif
        </div>
    @endif
    
    <div class="px-6 py-4">
        {{ $slot }}
    </div>
</div>