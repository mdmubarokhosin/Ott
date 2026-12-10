@props(['value'])

<label {{ $attributes->merge(['class' => 'block text-[13px] font-semibold text-gray-300 mb-2.5 rtl:text-right']) }}>
    {{ $value ?? $slot }}
</label>
