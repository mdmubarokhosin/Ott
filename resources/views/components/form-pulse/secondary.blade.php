{{-- Pulse-UI Button outline variant (border bg-input/30 hover:bg-input/50) --}}
@props(['disabled' => false])

<x-form-pulse.button :disabled="$disabled" {{ $attributes->merge(['type' => 'button', 'class' => 'border border-white/15 bg-white/[0.045] text-[#f8fafc] hover:bg-white/[0.10] hover:text-white']) }}>
    {{ $slot }}
</x-form-pulse.button>
