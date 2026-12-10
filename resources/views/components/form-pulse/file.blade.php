{{-- Pulse-UI file input --}}
@props(['disabled' => false])

<input {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => 'block w-full rounded-lg border border-white/15 bg-white/[0.045] px-2.5 py-2 text-sm cursor-pointer text-[#f8fafc] transition-colors outline-none placeholder:text-[#7f8ea8] focus-visible:border-[#4e80ee] focus-visible:ring-[3px] focus-visible:ring-[rgba(78,128,238,0.5)] disabled:opacity-50 file:bg-white/10 file:border-0 file:mr-4 file:cursor-pointer file:rounded-md file:px-3 file:py-1.5 file:text-xs file:font-medium file:text-[#e2e8f0]']) !!}>
