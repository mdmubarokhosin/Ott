{{-- Pulse-UI success (emerald solid) --}}
@props(['disabled' => false])

<x-form-pulse.button :disabled="$disabled" {{ $attributes->merge(['type' => 'submit', 'class' => 'bg-emerald-600 text-white hover:bg-emerald-600/80']) }}>
    {{ $slot }}
</x-form-pulse.button>
