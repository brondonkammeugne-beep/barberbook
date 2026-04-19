@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center px-1 pt-1 border-b-2 border-[#D4AF37] text-xs font-black uppercase tracking-[0.2em] text-[#1A1A1A] transition duration-150 ease-in-out'
            : 'inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-xs font-black uppercase tracking-[0.2em] text-gray-500 hover:text-[#1A1A1A] hover:border-[#D4AF37]/30 transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
