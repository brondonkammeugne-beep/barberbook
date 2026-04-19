<x-app-layout>
    <div class="min-h-screen bg-[#0B0E14] pb-24 sm:pb-12 text-white">
        
        {{-- Header Premium Obsidian --}}
        <div class="relative pt-16 pb-12 px-6 bg-[#050505] border-b border-[#D4AF37]/20">
            <div class="max-w-4xl mx-auto flex items-center gap-8">
                <a href="{{ route('services.index') }}" class="w-14 h-14 flex items-center justify-center rounded-2xl bg-[#0B0E14] border border-[#D4AF37]/20 text-[#D4AF37] hover:bg-[#D4AF37]/10 transition shadow-sm">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/></svg>
                </a>
                <div>
                    <h2 class="text-[10px] font-black uppercase tracking-[0.5em] text-[#D4AF37] mb-2">Expansion</h2>
                    <h1 class="text-4xl md:text-6xl text-white Outfit tracking-tighter uppercase font-black">NOUVEAU SOIN</h1>
                </div>
            </div>
        </div>

        <div class="max-w-4xl mx-auto px-6 py-16">
            <div class="glass-card bg-[#050505]/80 shadow-2xl border-[#D4AF37]/20 relative overflow-hidden rounded-[2.5rem]">
                <div class="absolute -top-12 -right-12 w-48 h-48 bg-[#D4AF37]/10 rounded-full blur-3xl"></div>
                
                <div class="p-10 border-b border-[#D4AF37]/10 bg-[#0B0E14]">
                    <h3 class="text-2xl text-white Outfit font-black uppercase tracking-tight">DÉTAILS DU SERVICE</h3>
                    <p class="text-[9px] font-black text-gray-400 uppercase tracking-[0.4em] mt-2 italic">Ajoutez une nouvelle prestation d'exception à votre catalogue</p>
                </div>

                {{-- AJOUT DE enctype="multipart/form-data" --}}
                <form action="{{ route('services.store') }}" method="POST" enctype="multipart/form-data" class="p-10 space-y-10">
                    @csrf

                    @if($errors->any())
                        <div class="bg-red-50 border border-red-100 rounded-3xl p-6 flex items-center gap-4 shadow-sm">
                            <div class="w-10 h-10 rounded-full bg-red-500/20 text-red-600 flex items-center justify-center text-xl font-bold">!</div>
                            <ul class="text-[10px] font-black text-red-800 uppercase tracking-widest italic">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- Nom du service --}}
                    <div>
                        <label for="name" class="block text-[10px] font-black text-[#D4AF37] uppercase tracking-[0.3em] mb-3">Désignation de la Prestation <span class="text-red-400 ml-1 italic">*</span></label>
                        <input id="name" type="text" name="name" value="{{ old('name') }}" placeholder="Ex: Coupe Signature & Barbe Royale" required
                               class="w-full bg-[#0B0E14] border-2 border-[#D4AF37]/20 rounded-2xl px-8 py-5 text-white font-black Outfit text-lg focus:border-[#D4AF37] focus:ring-0 transition-all shadow-inner placeholder-gray-600">
                    </div>

                    {{-- Description --}}
                    <div>
                        <label for="description" class="block text-[10px] font-black text-[#D4AF37] uppercase tracking-[0.3em] mb-3">Description Narrative (Optionnel)</label>
                        <textarea id="description" name="description" rows="3" placeholder="Décrivez l'expérience sensorielle de ce soin..."
                                  class="w-full bg-[#0B0E14] border-2 border-[#D4AF37]/20 rounded-2xl px-8 py-5 text-white font-medium text-sm focus:border-[#D4AF37] focus:ring-0 transition-all shadow-inner resize-none italic placeholder-gray-600">{{ old('description') }}</textarea>
                    </div>

                    {{-- Prix et Durée --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                        <div>
                            <label for="price" class="block text-[10px] font-black text-[#D4AF37] uppercase tracking-[0.3em] mb-3">Investissement (FCFA) <span class="text-red-400 ml-1 italic">*</span></label>
                            <div class="relative">
                                <input id="price" type="number" name="price" value="{{ old('price') }}" placeholder="5000" min="0" required
                                       class="w-full bg-[#0B0E14] border-2 border-[#D4AF37]/20 rounded-2xl px-8 py-5 text-white font-black Outfit text-2xl focus:border-[#D4AF37] focus:ring-0 transition-all shadow-inner pr-20 placeholder-gray-600">
                                <span class="absolute right-8 top-1/2 -translate-y-1/2 text-[10px] font-black text-gray-400 uppercase tracking-widest">CFA</span>
                            </div>
                        </div>

                        <div>
                            <label for="duration_minutes" class="block text-[10px] font-black text-[#D4AF37] uppercase tracking-[0.3em] mb-3">Temps Alloué (Minutes) <span class="text-red-400 ml-1 italic">*</span></label>
                            <div class="relative">
                                <input id="duration_minutes" type="number" name="duration_minutes" value="{{ old('duration_minutes') }}" placeholder="45" min="5" required
                                       class="w-full bg-[#0B0E14] border-2 border-[#D4AF37]/20 rounded-2xl px-8 py-5 text-white font-black Outfit text-2xl focus:border-[#D4AF37] focus:ring-0 transition-all shadow-inner pr-20 placeholder-gray-600">
                                <span class="absolute right-8 top-1/2 -translate-y-1/2 text-[10px] font-black text-gray-400 uppercase tracking-widest">MIN</span>
                            </div>
                        </div>
                    </div>

                    {{-- AJOUT : Upload de l'image --}}
                    <div>
                        <label class="block text-[10px] font-black text-[#D4AF37] uppercase tracking-[0.3em] mb-3">Visuel de la Prestation</label>
                        <div class="relative group">
                            <input type="file" name="image" id="image" class="hidden" accept="image/*">
                            <label for="image" class="cursor-pointer flex flex-col items-center justify-center w-full bg-[#0B0E14] border-2 border-dashed border-[#D4AF37]/20 rounded-3xl p-10 hover:border-[#D4AF37] transition-all group-hover:bg-white/5 shadow-inner">
                                <svg class="w-10 h-10 text-[#D4AF37] mb-3 opacity-50 group-hover:opacity-100 transition" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                <span class="text-[10px] font-black uppercase text-gray-400 tracking-widest">Cliquez pour importer un visuel HD</span>
                            </label>
                        </div>
                    </div>

                    {{-- Aperçu temps réel --}}
                    <div class="bg-[#0B0E14] border-2 border-[#D4AF37]/20 rounded-[2.5rem] p-10 shadow-inner group hidden" id="preview">
                        <div class="flex items-center gap-3 mb-6">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#D4AF37] animate-pulse"></span>
                            <p class="text-[9px] font-black text-[#D4AF37] uppercase tracking-[0.4em]">Aperçu de la Carte</p>
                        </div>
                        <div class="flex justify-between items-end">
                            <div class="flex-1">
                                <p class="text-2xl font-black text-white Outfit uppercase tracking-tight mb-2" id="preview-name">—</p>
                                <p class="text-xs text-gray-500 font-medium italic opacity-70" id="preview-desc"></p>
                            </div>
                            <div class="text-right pl-10 border-l border-[#D4AF37]/20">
                                <p class="text-3xl font-black text-[#D4AF37] Outfit tracking-tighter mb-1" id="preview-price">—</p>
                                <p class="text-[9px] font-black text-gray-400 uppercase tracking-widest" id="preview-duration">—</p>
                            </div>
                        </div>
                    </div>

                    <div class="pt-10 flex gap-6">
                        <button type="submit" class="bg-[#D4AF37] border border-[#D4AF37] text-black hover:bg-[#B8860B] flex-1 py-6 rounded-2xl text-[10px] font-black uppercase tracking-[0.3em] shadow-2xl transition-all">
                            ENREGISTRER LE SOIN
                        </button>
                        <a href="{{ route('services.index') }}" class="px-12 py-6 rounded-2xl bg-[#0B0E14] border-2 border-[#D4AF37]/20 text-[10px] font-black uppercase tracking-widest text-[#D4AF37] hover:bg-[#D4AF37]/10 transition flex items-center">
                            Annuler
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        const nameInput = document.getElementById('name');
        const priceInput = document.getElementById('price');
        const durationInput = document.getElementById('duration_minutes');
        const descInput = document.getElementById('description');
        const preview = document.getElementById('preview');

        function updatePreview() {
            const name = nameInput.value.trim();
            const price = parseInt(priceInput.value) || 0;
            const duration = parseInt(durationInput.value) || 0;
            const desc = descInput.value.trim();

            if (name || price) {
                preview.classList.remove('hidden');
                document.getElementById('preview-name').textContent = name || 'PRESTATION SANS NOM';
                document.getElementById('preview-price').textContent = price ? new Intl.NumberFormat('fr-FR').format(price) + ' CFA' : '—';
                document.getElementById('preview-duration').textContent = duration ? duration + ' MINUTES' : '—';
                document.getElementById('preview-desc').textContent = desc || 'Aucune description fournie.';
            } else {
                preview.classList.add('hidden');
            }
        }

        [nameInput, priceInput, durationInput, descInput].forEach(el => el.addEventListener('input', updatePreview));
    </script>
</x-app-layout>