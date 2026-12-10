{{-- Pulse-UI Button default variant (bg-primary hover:bg-primary/80) --}}
@props(['disabled' => false])

<x-form-pulse.button :disabled="$disabled" {{ $attributes->merge(['type' => 'submit', 'class' => 'bg-[#4e80ee] text-white hover:bg-[rgba(78,128,238,0.8)]']) }}>
    {{ $slot }}
</x-form-pulse.button>
