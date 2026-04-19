@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full ps-3 pe-4 py-3 border-l-4 border-[#D4AF37] bg-[#FAF9F6] text-start text-[10px] font-black uppercase tracking-widest text-[#D4AF37] transition duration-150 ease-in-out'
            : 'block w-full ps-3 pe-4 py-3 border-l-4 border-transparent text-start text-[10px] font-black uppercase tracking-widest text-gray-500 hover:text-[#1A1A1A] hover:bg-[#FAF9F6] hover:border-[#D4AF37]/30 transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
