@props(['disabled' => false])

<input {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => 'bg-[#FAF9F6] border-[#D4AF37]/10 focus:border-[#D4AF37] focus:ring-0 rounded-[1.25rem] px-6 py-4 text-[#1A1A1A] font-medium transition-all shadow-inner placeholder:text-gray-300 w-full']) !!}>
