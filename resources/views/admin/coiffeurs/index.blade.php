<x-app-layout>
    <div class="min-h-screen bg-[#0B0E14] pb-12 text-white">
        
        {{-- Header Premium --}}
        <div class="relative pt-16 pb-24 px-6 overflow-hidden bg-[#050505] border-b border-[#D4AF37]/10">
            <div class="absolute top-0 left-0 w-full h-full bg-gradient-to-br from-[#D4AF37]/5 to-transparent"></div>
            <div class="max-w-7xl mx-auto relative z-10">
                <div class="flex flex-col md:flex-row justify-between items-start md:items-end gap-10">
                    <div>
                        <h2 class="text-[10px] font-black uppercase tracking-[0.5em] text-[#D4AF37] mb-3">Gestion de l'Équipe</h2>
                        <h1 class="text-4xl md:text-7xl text-white Outfit tracking-tighter uppercase font-black">NOS EXPERTS</h1>
                    </div>
                    <div class="flex flex-wrap gap-4 w-full md:w-auto">
                        <a href="{{ route('admin.dashboard') }}" class="px-6 py-4 rounded-2xl bg-[#0B0E14] border border-[#D4AF37]/20 text-[10px] font-black uppercase tracking-widest text-[#D4AF37] hover:bg-[#D4AF37]/10 transition flex items-center gap-2 shadow-sm">
                            Dashboard
                        </a>
                        <a href="{{ route('admin.coiffeurs.create') }}" class="btn-premium px-8 flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M12 4.5v15m7.5-7.5h-15"/></svg>
                            Ajouter un Maître
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-6 -mt-12 relative z-20 space-y-10">

            {{-- Message de succès / erreur --}}
            @if(session('success'))
                <div class="glass-card bg-emerald-50 border-emerald-200 p-6 flex items-center gap-4 shadow-xl border-l-4 border-l-emerald-500 animate-float">
                    <div class="w-10 h-10 rounded-full bg-emerald-500/20 text-emerald-600 flex items-center justify-center text-xl font-bold">✓</div>
                    <p class="text-sm font-black text-emerald-800 uppercase tracking-widest">{{ session('success') }}</p>
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
                @forelse($coiffeurs as $coiffeur)
                    <div class="glass-card bg-[#050505] p-8 border-[#D4AF37]/10 group hover:border-[#D4AF37]/30 transition-all duration-700 shadow-2xl relative overflow-hidden">
                        <div class="absolute -top-12 -right-12 w-40 h-40 bg-[#D4AF37]/5 rounded-full blur-3xl group-hover:bg-[#D4AF37]/10 transition-all duration-700"></div>
                        
                        <div class="flex items-center gap-6 mb-8 relative z-10">
                            <div class="w-20 h-20 rounded-3xl bg-[#0B0E14] border border-[#D4AF37]/20 flex items-center justify-center text-3xl font-black text-[#D4AF37] shadow-inner group-hover:rotate-3 transition-transform duration-500">
                                {{ strtoupper(substr($coiffeur->name, 0, 1)) }}
                            </div>
                            <div>
                                <h3 class="text-2xl font-black text-white Outfit uppercase tracking-tight">{{ $coiffeur->name }}</h3>
                                <div class="flex items-center gap-3 mt-1">
                                    <p class="text-[9px] font-black text-[#D4AF37] uppercase tracking-[0.4em] italic">{{ $coiffeur->specialty ?? 'Maître Barbier' }}</p>
                                    @php $avgRating = $coiffeur->reviews()->avg('rating'); $reviewCount = $coiffeur->reviews()->count(); @endphp
                                    @if($reviewCount > 0)
                                        <div class="flex items-center gap-1.5 px-2 py-0.5 rounded-full bg-[#D4AF37]/5 border border-[#D4AF37]/10">
                                            <svg class="w-2.5 h-2.5 fill-[#D4AF37]" viewBox="0 0 20 20"><path d="M10 15l-5.878 3.09 1.123-6.545L.489 6.91l6.572-.955L10 0l2.939 5.955 6.572.955-4.756 4.635 1.123 6.545z"/></svg>
                                            <span class="text-[9px] font-black text-[#D4AF37]">{{ number_format($avgRating, 1) }} ({{ $reviewCount }})</span>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-between mt-10 pt-8 border-t border-[#D4AF37]/10 relative z-10">
                            <span class="inline-flex items-center px-4 py-1.5 rounded-full text-[9px] font-black uppercase tracking-widest {{ $coiffeur->is_active ? 'bg-emerald-50 text-emerald-600 border border-emerald-100' : 'bg-red-50 text-red-600 border border-red-100' }}">
                                <span class="w-1.5 h-1.5 rounded-full mr-2 {{ $coiffeur->is_active ? 'bg-emerald-500 animate-pulse' : 'bg-red-500' }}"></span>
                                {{ $coiffeur->is_active ? 'Service Actif' : 'Indisponible' }}
                            </span>
                            
                            <div class="flex items-center gap-3">
                                <a href="{{ route('admin.coiffeurs.edit', $coiffeur) }}" class="w-12 h-12 rounded-2xl bg-[#0B0E14] text-gray-400 hover:text-[#D4AF37] hover:border-[#D4AF37]/30 border border-[#D4AF37]/20 flex items-center justify-center transition shadow-sm" title="Éditer Profil">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/></svg>
                                </a>
                                <form action="{{ route('admin.coiffeurs.destroy', $coiffeur) }}" method="POST" onsubmit="return confirm('Supprimer définitivement cet expert ?')" class="inline">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="w-12 h-12 rounded-2xl bg-red-50 text-red-400 hover:bg-red-500 hover:text-white border border-red-100 flex items-center justify-center transition shadow-sm" title="Supprimer">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full py-24 text-center glass-card bg-[#050505] border border-dashed border-[#D4AF37]/40 rounded-[2.5rem] shadow-2xl">
                        <div class="inline-flex items-center justify-center w-24 h-24 rounded-full bg-[#0B0E14] text-[#D4AF37] mb-8 shadow-lg border border-[#D4AF37]/20">
                            <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        </div>
                        <h3 class="text-2xl text-white font-black Outfit uppercase tracking-tight mb-3">L'Équipe est vide</h3>
                        <p class="text-gray-400 text-xs mb-10 font-black uppercase tracking-widest italic">Commencez l'aventure en ajoutant votre premier Maître Artisan.</p>
                        <a href="{{ route('admin.coiffeurs.create') }}" class="btn-premium px-12 py-5">
                            Recruter un Expert
                        </a>
                    </div>
                @endforelse
            </div>
            
        </div>
    </div>
</x-app-layout>
