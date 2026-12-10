{{-- Pulse-UI Button base (rounded-lg text-sm font-medium) --}}
@props(['disabled' => false, 'size' => 'md', 'href' => false])

@php
    $size = [
        'xs' => 'h-6 px-2 text-xs rounded-[min(0.5rem,10px)] gap-1',
        'sm' => 'h-7 px-2.5 text-[0.8rem] rounded-[min(0.5rem,12px)] gap-1',
        'md' => 'h-8 px-2.5 gap-1.5',
        'lg' => 'h-9 px-2.5 gap-1.5',
        'icon' => 'w-8 h-8',
    ][$size ?? 'md']
@endphp
@if($href)
    <a {!! $attributes->merge(['href'=> $href,'class' => "inline-flex shrink-0 whitespace-nowrap $size items-center justify-center rounded-lg border border-transparent text-sm font-medium transition-all outline-none select-none active:translate-y-px disabled:pointer-events-none disabled:opacity-50 focus-visible:ring-[3px] focus-visible:ring-[rgba(78,128,238,0.5)]"]) !!}>
        {{ $slot }}
    </a>
@else
    <button {{ $disabled ? 'disabled' : '' }} {{ $attributes->merge(['class' => "inline-flex shrink-0 whitespace-nowrap $size items-center justify-center rounded-lg border border-transparent text-sm font-medium transition-all outline-none select-none active:translate-y-px disabled:pointer-events-none disabled:opacity-50 focus-visible:ring-[3px] focus-visible:ring-[rgba(78,128,238,0.5)]"]) }}>
        {{ $slot }}
    </button>
@endif
