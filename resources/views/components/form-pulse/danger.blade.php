{{-- Pulse-UI destructive (solid) --}}
@props(['disabled' => false])

<x-form-pulse.button :disabled="$disabled" {{ $attributes->merge(['type' => 'submit', 'class' => 'bg-[#ef4443] text-white hover:bg-[rgba(239,68,67,0.8)]']) }}>
    {{ $slot }}
</x-form-pulse.button>
