{{-- Pulse-UI Input (h-8 rounded-lg border-input bg-transparent px-2.5 text-sm ring-3 ring-ring/50) --}}
@props(['disabled' => false, 'size' => 'md'])

@php
    $size = [
        'xs' => 'h-6 px-2 text-xs rounded-[min(0.5rem,10px)]',
        'sm' => 'h-7 px-2.5 text-[0.8rem] rounded-[min(0.5rem,12px)]',
        'md' => 'h-8 px-2.5 text-sm rounded-lg',
        'lg' => 'h-9 px-2.5 text-sm rounded-lg',
        'xl' => 'h-10 px-3 text-sm rounded-lg',
    ][$size ?? 'md']
@endphp

<input {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => 'w-full min-w-0 rounded-lg border border-white/15 bg-white/[0.045] '.$size.' text-[#f8fafc] transition-colors outline-none placeholder:text-[#7f8ea8] focus-visible:border-[#4e80ee] focus-visible:ring-[3px] focus-visible:ring-[rgba(78,128,238,0.5)] disabled:cursor-not-allowed disabled:opacity-50']) !!}>
