@props(['disabled' => false])

<x-form.button :disabled="$disabled" {{ $attributes->merge(['type' => 'button', 'class' => 'border bg-gray-800/80 border-gray-700/80 text-gray-300 shadow-sm align-middle hover:bg-gray-700/80 hover:text-white focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-gray-950 focus:ring-primary-500/50 transition-all text-sm']) }}>
    {{ $slot }}
</x-form.button>
