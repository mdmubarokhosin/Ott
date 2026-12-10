{{-- Pulse-UI destructive (soft: bg-destructive/10 text-destructive hover:bg-destructive/20) --}}
@props(['disabled' => false])

<x-form-pulse.button :disabled="$disabled" {{ $attributes->merge(['type' => 'button', 'class' => 'bg-[rgba(239,68,67,0.15)] text-[#ef4443] hover:bg-[rgba(239,68,67,0.25)]']) }}>
    {{ $slot }}
</x-form-pulse.button>
