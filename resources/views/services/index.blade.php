<x-app-layout>
    <div class="min-h-screen bg-[#050505] pb-24 sm:pb-12">
        
        {{-- Header Obsidian --}}
        <div class="pt-24 pb-20 px-6 bg-[#0B0E14] border-b border-[#D4AF37]/20 relative overflow-hidden">
            <div class="absolute top-0 left-1/4 w-96 h-96 bg-[#D4AF37]/10 rounded-full blur-[120px]"></div>
            
            <div class="max-w-7xl mx-auto relative z-10">
                <div class="flex flex-col md:flex-row justify-between items-start md:items-end gap-8">
                    <div class="reveal">
                        <h2 class="text-[10px] font-black uppercase tracking-[0.8em] text-[#D4AF37] mb-6">Expertise & Maîtrise</h2>
                        <h1 class="text-6xl md:text-9xl text-white Outfit tracking-tighter uppercase font-black leading-none italic">
                            NOS <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#D4AF37] to-[#B8860B]">SERVICES</span>
                        </h1>
                    </div>
                    @if(auth()->check() && auth()->user()->is_admin)
                        <a href="{{ route('services.create') }}" class="btn-premium px-12 py-5 shadow-[#D4AF37]/20">
                            NOUVELLE PRESTATION
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-6 py-20 relative z-10">
            {{-- Elite Success Message --}}
            @if(session('success'))
                <div class="glass-card mb-16 bg-emerald-500/5 border-emerald-500/20 p-8 flex items-center gap-6 shadow-2xl border-l-[6px] border-l-emerald-500 reveal">
                    <div class="w-12 h-12 rounded-xl bg-emerald-500/20 text-emerald-400 flex items-center justify-center text-xl font-black">✓</div>
                    <p class="text-[11px] font-black text-emerald-400 uppercase tracking-[0.3em]">{{ session('success') }}</p>
                </div>
            @endif

            {{-- Services Grid --}}
            @if($services->isEmpty())
                <div class="glass-card p-32 text-center bg-transparent border-dashed border-white/10 reveal">
                    <div class="w-24 h-24 bg-white/5 rounded-3xl flex items-center justify-center mx-auto mb-10 text-4xl border border-white/5">✂️</div>
                    <p class="text-gray-500 font-black uppercase tracking-[0.4em] text-[10px] mb-10">L'excellence se prépare... Revenez bientôt.</p>
                    @if(auth()->check() && auth()->user()->is_admin)
                        <a href="{{ route('services.create') }}" class="btn-premium px-16">CRÉER LE PREMIER SERVICE</a>
                    @endif
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-10 lg:gap-14">
                    @php
                        $icons = ['✂️', '🪒', '🧔', '💆‍♂️', '💈', '🧴', '🚿', '✨'];
                    @endphp

                    @foreach($services as $i => $service)
                    <div class="reveal glass-card group overflow-hidden bg-[#0B0E14]/80 hover:bg-[#1A1A1A] transition-all duration-500 shadow-2xl border-[#D4AF37]/10 hover:border-[#D4AF37]/30 rounded-[2rem]">
                        
                        {{-- Visual Header (Image ou Emoji) --}}
                        <div class="h-64 relative overflow-hidden">
                            @if($service->image)
                                <img src="{{ asset('storage/' . $service->image) }}" 
                                     alt="{{ $service->name }}" 
                                     class="w-full h-full object-cover opacity-60 group-hover:scale-110 group-hover:opacity-80 transition-all duration-700">
                                <div class="absolute inset-0 bg-gradient-to-t from-[#020617] to-transparent"></div>
                            @else
                                <div class="w-full h-full flex items-center justify-center bg-white/5">
                                    <span class="text-7xl opacity-40 group-hover:scale-110 transition-transform duration-500">
                                        {{ $icons[$i % count($icons)] }}
                                    </span>
                                </div>
                            @endif

                            {{-- Badge Prix flottant --}}
                            <div class="absolute top-6 right-6 bg-[#0B0E14]/90 backdrop-blur-md border border-[#D4AF37]/20 px-4 py-2 rounded-xl">
                                <p class="text-[#D4AF37] font-black text-xs Outfit">{{ number_format($service->price, 0, ',', ' ') }} <span class="text-[8px]">CFA</span></p>
                            </div>
                        </div>

                        {{-- Details --}}
                        <div class="px-10 pb-10 pt-6 space-y-6 relative z-10">
                            <div>
                                <h3 class="text-white font-black text-2xl Outfit tracking-tight uppercase group-hover:text-[#D4AF37] transition-colors">{{ $service->name }}</h3>
                                <div class="w-8 h-1 bg-[#D4AF37] mt-3 group-hover:w-16 transition-all duration-500"></div>
                            </div>

                            @if($service->description)
                                <p class="text-gray-500 text-[10px] leading-relaxed uppercase font-bold tracking-[0.15em] line-clamp-2 italic">
                                    "{{ $service->description }}"
                                </p>
                            @endif

                            <div class="flex items-center gap-4 py-4 border-y border-white/5">
                                <div class="flex-1">
                                    <p class="text-[8px] font-black text-gray-500 uppercase tracking-widest mb-1">Durée du soin</p>
                                    <p class="text-white font-black Outfit">{{ $service->duration_minutes }} <span class="text-[#D4AF37] text-[10px] italic">MINUTES</span></p>
                                </div>
                            </div>

                            <div class="pt-2 flex gap-3">
                                <a href="{{ route('appointments.create', ['service' => $service->id]) }}"
                                   class="bg-[#D4AF37] hover:bg-[#B8860B] text-black flex-1 py-4 rounded-xl text-center text-[9px] font-black tracking-[0.2em] transition-all shadow-lg shadow-[#D4AF37]/20">
                                    RÉSERVER L'EXPÉRIENCE
                                </a>
                                
                                @if(auth()->check() && auth()->user()->is_admin)
                                    <a href="{{ route('services.edit', $service) }}" class="w-12 h-12 rounded-xl bg-white/5 border border-white/10 flex items-center justify-center text-gray-500 hover:text-[#D4AF37] hover:border-[#D4AF37]/50 transition-all">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            @endif

            {{-- Footer Status --}}
            @if($services->isNotEmpty())
                <div class="mt-24 glass-card p-10 flex flex-col md:flex-row justify-between items-center bg-[#0B0E14] border-[#D4AF37]/20 shadow-2xl reveal">
                    <div class="flex items-center gap-6">
                        <div class="relative flex h-3 w-3">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-[#D4AF37] opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-3 w-3 bg-[#B8860B]"></span>
                        </div>
                        <p class="text-[10px] font-black text-gray-500 uppercase tracking-[0.5em]">
                            Disponibilité : <span class="text-white ml-3 Outfit text-2xl">{{ $services->count() }}</span> <span class="text-xs ml-1 italic text-[#D4AF37]">Options Signature</span>
                        </p>
                    </div>
                    <p class="text-[10px] font-black text-[#D4AF37] uppercase tracking-[0.6em] mt-6 md:mt-0">
                        Prestige • Précision • Identité
                    </p>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>