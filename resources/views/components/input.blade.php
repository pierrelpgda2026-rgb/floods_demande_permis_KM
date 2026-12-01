@props([
    'label' => null,
    'type' => 'text',
    'placeholder' => null,
    'error' => null,
    'help' => null,
])

<div class="mb-4">
    @if($label)
        <label class="block text-sm font-semibold text-[#333] mb-2">
            {{ $label }}
            @if($attributes->has('required'))
                <span class="text-[#d73027]">*</span>
            @endif
        </label>
    @endif
    
    <input 
        type="{{ $type }}" 
        placeholder="{{ $placeholder }}"
        class="w-full px-4 py-2 border border-[#ddd] rounded-lg text-base focus:outline-none focus:ring-2 focus:ring-[#3388ff] focus:border-transparent transition-all {{ $error ? 'border-[#d73027] bg-[#ffe8e8]' : '' }}"
        {{ $attributes }}
    />
    
    @if($error)
        <p class="text-xs text-[#d73027] mt-1">{{ $error }}</p>
    @endif
    
    @if($help)
        <p class="text-xs text-[#888] mt-1">{{ $help }}</p>
    @endif
</div>