{{-- Pulse-UI Textarea --}}
@props(['disabled' => false, 'size' => 'md'])

@php
    $size = [
        'xs' => 'px-2 py-1.5 text-xs rounded-[min(0.5rem,10px)]',
        'sm' => 'px-2.5 py-1.5 text-[0.8rem] rounded-[min(0.5rem,12px)]',
        'md' => 'px-2.5 py-2 text-sm rounded-lg',
        'lg' => 'px-2.5 py-2.5 text-sm rounded-lg',
        'xl' => 'px-3 py-3 text-sm rounded-lg',
    ][$size ?? 'md']
@endphp

<textarea {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => 'w-full min-w-0 rounded-lg border border-white/15 bg-white/[0.045] '.$size.' text-[#f8fafc] transition-colors outline-none placeholder:text-[#7f8ea8] focus-visible:border-[#4e80ee] focus-visible:ring-[3px] focus-visible:ring-[rgba(78,128,238,0.5)] disabled:cursor-not-allowed disabled:opacity-50']) !!}>{{$slot}}</textarea>
