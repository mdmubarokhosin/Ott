{{-- Pulse-UI Label (text-sm font-medium) --}}
@props(['value'])

<label {{ $attributes->merge(['class' => 'block text-sm font-medium text-[#e2e8f0] mb-2 rtl:text-right']) }}>
    {{ $value ?? $slot }}
</label>
