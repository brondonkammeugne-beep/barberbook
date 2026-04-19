@props(['disabled' => false])

<button {{ $disabled ? 'disabled' : '' }} {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-10 py-4 bg-[#D4AF37] border border-transparent rounded-2xl font-black text-[10px] text-white uppercase tracking-[0.3em] hover:bg-[#B8860B] active:bg-[#996515] focus:outline-none focus:ring-2 focus:ring-[#D4AF37] focus:ring-offset-2 transition-all duration-300 shadow-lg hover:shadow-xl active:scale-[0.98]']) }}>
    {{ $slot }}
</button>
