@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-bold text-[10px] uppercase tracking-[0.3em] text-gray-500 mb-2 ml-1 Outfit']) }}>
    {{ $value ?? $slot }}
</label>