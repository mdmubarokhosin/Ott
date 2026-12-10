{{-- Pulse-UI link/ghost variant --}}
@props(['disabled' => false])

<x-form-pulse.button :disabled="$disabled" {{ $attributes->merge(['type' => 'button', 'class' => 'text-[#4e80ee] hover:bg-white/5 hover:text-[#6c94f1]']) }}>
    {{ $slot }}
</x-form-pulse.button>
