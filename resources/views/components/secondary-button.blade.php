<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center px-8 py-3 bg-white border-2 border-[#D4AF37]/20 rounded-2xl font-black text-[10px] text-gray-500 uppercase tracking-widest hover:bg-[#FAF9F6] focus:outline-none transition-all duration-300 shadow-sm disabled:opacity-25']) }}>
    {{ $slot }}
</button>
