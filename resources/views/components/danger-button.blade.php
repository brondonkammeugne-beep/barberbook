<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center px-8 py-3 bg-red-50 border-2 border-red-100 rounded-2xl font-black text-[10px] text-red-600 uppercase tracking-widest hover:bg-red-500 hover:text-white hover:border-red-500 focus:outline-none transition-all duration-300 shadow-sm']) }}>
    {{ $slot }}
</button>
