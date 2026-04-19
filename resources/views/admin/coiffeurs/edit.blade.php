<x-app-layout>
    <div class="min-h-screen bg-[#0B0E14] pb-24 sm:pb-12 text-white">
        
        {{-- Header Premium --}}
        <div class="relative pt-16 pb-12 px-6 bg-[#050505] border-b border-[#D4AF37]/10">
            <div class="max-w-4xl mx-auto flex items-center gap-8">
                <a href="{{ route('admin.coiffeurs.index') }}" class="w-14 h-14 flex items-center justify-center rounded-2xl bg-[#0B0E14] border border-[#D4AF37]/20 text-[#D4AF37] hover:bg-[#D4AF37]/10 transition shadow-sm">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
                </a>
                <div>
                    <h2 class="text-[10px] font-black uppercase tracking-[0.5em] text-[#D4AF37] mb-2">Mise à jour</h2>
                    <h1 class="text-4xl md:text-6xl text-white Outfit tracking-tighter uppercase font-black">MODIFIER L'EXPERT</h1>
                </div>
            </div>
        </div>

        <div class="max-w-4xl mx-auto px-6 py-16">
            <div class="glass-card bg-[#050505] shadow-2xl border-[#D4AF37]/20 relative overflow-hidden">
                <div class="absolute -top-12 -right-12 w-48 h-48 bg-[#D4AF37]/5 rounded-full blur-3xl"></div>
                
                <div class="p-10 border-b border-[#D4AF37]/10 bg-[#0B0E14]/50">
                    <h3 class="text-2xl text-white Outfit font-black uppercase tracking-tight">DOSSIER DE : {{ $coiffeur->name }}</h3>
                    <p class="text-[9px] font-black text-gray-400 uppercase tracking-[0.4em] mt-2 italic">Mettez à jour les compétences ou la disponibilité du collaborateur</p>
                </div>

                <form action="{{ route('admin.coiffeurs.update', $coiffeur) }}" method="POST" class="p-10 space-y-10">
                    @csrf
                    @method('PUT')

                    @if($errors->any())
                        <div class="bg-red-50 border border-red-100 rounded-3xl p-6 flex items-center gap-4 animate-float shadow-sm">
                            <div class="w-10 h-10 rounded-full bg-red-500/20 text-red-600 flex items-center justify-center text-xl font-bold">!</div>
                            <ul class="text-[10px] font-black text-red-800 uppercase tracking-widest italic">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                        <div>
                            <label for="name" class="block text-[10px] font-black text-[#D4AF37] uppercase tracking-[0.3em] mb-3">Nom de l'Expert <span class="text-red-400 ml-1 italic">*</span></label>
                            <input id="name" type="text" name="name" value="{{ old('name', $coiffeur->name) }}" required
                                   class="w-full bg-[#0B0E14] border-2 border-[#D4AF37]/20 rounded-2xl px-8 py-5 text-white font-black Outfit text-lg focus:border-[#D4AF37] focus:ring-0 transition-all shadow-inner">
                        </div>

                        <div>
                            <label for="specialty" class="block text-[10px] font-black text-[#D4AF37] uppercase tracking-[0.3em] mb-3">Spécialité Principale</label>
                            <input id="specialty" type="text" name="specialty" value="{{ old('specialty', $coiffeur->specialty) }}"
                                   class="w-full bg-[#0B0E14] border-2 border-[#D4AF37]/20 rounded-2xl px-8 py-5 text-white font-black Outfit text-lg focus:border-[#D4AF37] focus:ring-0 transition-all shadow-inner">
                        </div>
                    </div>

                    <div class="flex items-center gap-6 p-6 rounded-3xl bg-[#0B0E14] border border-[#D4AF37]/20 group hover:border-[#D4AF37]/40 transition-all shadow-sm">
                        <div class="relative inline-flex items-center cursor-pointer">
                            <input id="is_active" type="checkbox" name="is_active" class="sr-only peer" {{ old('is_active', $coiffeur->is_active) ? 'checked' : '' }}>
                            <div class="w-14 h-8 bg-gray-800 peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[4px] after:left-[4px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-6 after:w-6 after:transition-all peer-checked:bg-[#D4AF37] shadow-inner"></div>
                        </div>
                        <div>
                            <label for="is_active" class="text-[10px] font-black text-white uppercase tracking-widest">Maître Actif en Salon</label>
                            <p class="text-[8px] font-black text-gray-500 uppercase tracking-widest mt-0.5">Si décoché, l'expert ne pourra plus recevoir de nouvelles réservations</p>
                        </div>
                    </div>

                    <div class="pt-10 flex gap-6">
                        <button type="submit" class="btn-premium flex-1 py-6 text-base tracking-[0.3em] shadow-[0_15px_40px_rgba(212,175,55,0.3)]">
                            ENREGISTRER LES MODIFICATIONS
                        </button>
                        <a href="{{ route('admin.coiffeurs.index') }}" class="px-12 py-6 rounded-2xl bg-[#0B0E14] border border-[#D4AF37]/20 text-[10px] font-black uppercase tracking-widest text-[#D4AF37] hover:bg-[#D4AF37]/10 transition flex items-center shadow-sm">
                            Retour
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
