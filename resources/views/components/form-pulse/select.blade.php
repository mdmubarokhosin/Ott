{{-- Pulse-UI Select --}}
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

<select {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => 'w-full min-w-0 rounded-lg border border-white/15 bg-white/[0.045] '.$size.' text-[#f8fafc] transition-colors outline-none focus:border-[#4e80ee] focus:ring-[3px] focus:ring-[rgba(78,128,238,0.5)] disabled:cursor-not-allowed disabled:opacity-50']) !!}>
    {{ $slot }}
    {{ $append ?? '' }}
</select>
