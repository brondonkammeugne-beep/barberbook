<x-app-layout>
    <div class="min-h-screen bg-[#020617] py-20">
        <div class="max-w-7xl mx-auto px-6">
            
            {{-- Header --}}
            <div class="mb-16 reveal">
                <h2 class="text-[10px] font-black uppercase tracking-[0.8em] text-[#D4AF37] mb-4">Réservation Privée</h2>
                <h1 class="text-5xl md:text-7xl text-white Outfit tracking-tighter uppercase font-black leading-none italic">
                    VOTRE <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#D4AF37] to-[#B8860B]">SÉANCE</span>
                </h1>
            </div>

            <form method="POST" action="{{ route('appointments.store') }}" id="appointment-form">
                @csrf

                @if($errors->any())
                    <div class="mb-10 p-6 glass-card bg-red-500/10 border-red-500/20 shadow-2xl reveal">
                        <div class="flex items-center gap-4 mb-4">
                            <div class="w-8 h-8 rounded-full bg-red-500/20 text-red-500 flex items-center justify-center font-black text-xl">!</div>
                            <h3 class="text-red-500 font-black tracking-widest uppercase text-sm">Action Requise</h3>
                        </div>
                        <ul class="list-disc pl-14 text-red-400 text-xs font-bold uppercase tracking-widest space-y-1">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-16">
                    
                    {{-- Colonne de gauche : Formulaire par étapes --}}
                    <div class="lg:col-span-2 space-y-20">
                        
                        {{-- 1. Sélection du Service --}}
                        <section class="reveal">
                            <div class="flex items-center gap-6 mb-10">
                                <span class="w-12 h-12 rounded-2xl bg-[#D4AF37] text-black flex items-center justify-center font-black Outfit text-xl shadow-[0_0_20px_rgba(212,175,55,0.4)]">01</span>
                                <h3 class="text-3xl font-black text-white Outfit uppercase tracking-tight">Le Service Elite</h3>
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                @forelse($services as $service)
                                    <label class="relative cursor-pointer group">
                                        <input type="radio" name="service_id" value="{{ $service->id }}" class="peer sr-only" 
                                               data-name="{{ $service->name }}" 
                                               data-price="{{ number_format($service->price, 0, ',', ' ') }}" 
                                               data-duration="{{ $service->duration_minutes }}" required>
                                        
                                        <div class="glass-card p-8 bg-white/[0.03] border-white/5 peer-checked:border-[#D4AF37] peer-checked:bg-[#D4AF37]/5 transition-all duration-500">
                                            <div class="flex justify-between items-start mb-6">
                                                <h4 class="font-black text-white Outfit uppercase tracking-tight text-lg">{{ $service->name }}</h4>
                                                <div class="w-3 h-3 rounded-full border-2 border-white/20 peer-checked:bg-[#D4AF37] peer-checked:border-[#D4AF37] transition-all"></div>
                                            </div>
                                            <div class="flex justify-between items-end">
                                                <span class="text-[9px] font-black text-gray-500 uppercase tracking-widest italic">{{ $service->duration_minutes }} MIN DE SOIN</span>
                                                <span class="text-2xl font-black text-[#D4AF37] Outfit tracking-tighter">{{ number_format($service->price, 0, ',', ' ') }} <small class="text-[10px]">CFA</small></span>
                                            </div>
                                        </div>
                                    </label>
                                @empty
                                    <div class="col-span-full p-8 border border-dashed border-white/10 rounded-2xl text-center">
                                        <p class="text-gray-400 text-xs font-black uppercase tracking-widest italic mb-4">Aucun service n'est actuellement disponible.</p>
                                        @if(auth()->check() && auth()->user()->is_admin)
                                            <a href="{{ route('services.create') }}" class="text-[#D4AF37] text-[10px] font-black tracking-widest uppercase hover:underline">Créer un service →</a>
                                        @endif
                                    </div>
                                @endforelse
                            </div>
                        </section>

                        {{-- 2. Sélection de l'Expert --}}
                        <section class="reveal">
                            <div class="flex items-center gap-6 mb-10">
                                <span class="w-12 h-12 rounded-2xl bg-white/5 text-white flex items-center justify-center font-black Outfit text-xl border border-white/10">02</span>
                                <h3 class="text-3xl font-black text-white Outfit uppercase tracking-tight">L'Expert Grooming</h3>
                            </div>
                            
                            <div class="grid grid-cols-2 md:grid-cols-3 gap-6">
                                @forelse($coiffeurs as $coiffeur)
                                    <label class="relative cursor-pointer group text-center">
                                        <input type="radio" name="coiffeur_id" value="{{ $coiffeur->id }}" class="peer sr-only" 
                                               data-name="{{ $coiffeur->name }}" required>
                                        
                                        <div class="glass-card p-8 bg-white/[0.03] border-white/5 peer-checked:border-[#D4AF37] peer-checked:bg-[#D4AF37]/5 transition-all duration-500">
                                            <div class="w-16 h-16 mx-auto rounded-3xl bg-white/5 border border-white/5 flex items-center justify-center text-2xl font-black text-[#D4AF37] mb-4 group-hover:scale-110 transition-transform">
                                                {{ strtoupper(substr($coiffeur->name, 0, 1)) }}
                                            </div>
                                            <h4 class="font-black text-white Outfit uppercase tracking-tight text-sm">{{ $coiffeur->name }}</h4>
                                            <p class="text-[8px] font-black text-gray-500 uppercase tracking-widest mt-2">{{ $coiffeur->specialty ?? 'MAÎTRE BARBIER' }}</p>
                                        </div>
                                    </label>
                                @empty
                                    <div class="col-span-full p-8 border border-dashed border-white/10 rounded-2xl text-center">
                                        <p class="text-gray-400 text-xs font-black uppercase tracking-widest italic mb-4">L'équipe n'est pas encore enregistrée.</p>
                                        @if(auth()->check() && auth()->user()->is_admin)
                                            <a href="{{ route('admin.coiffeurs.create') }}" class="text-[#D4AF37] text-[10px] font-black tracking-widest uppercase hover:underline">Recruter un expert →</a>
                                        @endif
                                    </div>
                                @endforelse
                            </div>
                        </section>

                        {{-- 3. Date & Créneau --}}
                        <section id="slot-selection-box" class="reveal opacity-40 pointer-events-none transition-all duration-700">
                            <div class="flex items-center gap-6 mb-10">
                                <span class="w-12 h-12 rounded-2xl bg-white/5 text-white flex items-center justify-center font-black Outfit text-xl border border-white/10">03</span>
                                <h3 class="text-3xl font-black text-white Outfit uppercase tracking-tight">Date & Créneau</h3>
                            </div>
                            
                            <div class="glass-card bg-white/[0.02] p-10 border-white/5">
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
                                    {{-- Date Picker --}}
                                    <div>
                                        <label class="block text-[10px] font-black text-[#D4AF37] uppercase tracking-[0.4em] mb-6">Calendrier</label>
                                        <input type="date" id="appointment_date" name="date" 
                                               min="{{ date('Y-m-d') }}"
                                               class="w-full bg-black/40 border-2 border-white/5 rounded-2xl px-6 py-5 text-white font-black Outfit focus:border-[#D4AF37] focus:ring-0 transition-all appearance-none">
                                    </div>
                                    
                                    {{-- Slots --}}
                                    <div>
                                        <label class="block text-[10px] font-black text-[#D4AF37] uppercase tracking-[0.4em] mb-6">Heures Disponibles</label>
                                        <div id="slots-grid" class="grid grid-cols-3 gap-3">
                                            <p class="col-span-full text-[10px] font-black text-gray-600 uppercase tracking-widest italic py-4">Sélectionnez d'abord une date...</p>
                                        </div>
                                    </div>
                                </div>
                                <input type="hidden" name="appointment_time" id="final_appointment_time">
                            </div>
                        </section>
                    </div>

                    {{-- Colonne de droite : Récapitulatif --}}
                    <div class="lg:col-span-1">
                        <div class="sticky top-10 reveal">
                            <div class="glass-card bg-gradient-to-br from-[#0B0E14] to-[#050505] p-12 text-white border-[#D4AF37]/20 shadow-2xl relative overflow-hidden">
                                {{-- Glow effect --}}
                                <div class="absolute -top-20 -right-20 w-64 h-64 bg-[#D4AF37]/10 rounded-full blur-[80px]"></div>
                                
                                <h3 class="text-[10px] font-black uppercase tracking-[0.6em] text-[#D4AF37] mb-12">RÉSUMÉ DE SESSION</h3>
                                
                                <div class="space-y-10 relative z-10">
                                    <div class="group">
                                        <p class="text-[9px] font-black text-gray-500 uppercase tracking-widest mb-3 group-hover:text-[#D4AF37] transition-colors">Service sélectionné</p>
                                        <p id="recap-service" class="text-2xl font-black Outfit tracking-tight uppercase">—</p>
                                        <p id="recap-duration" class="text-[9px] font-black text-[#D4AF37]/60 uppercase tracking-widest mt-2">—</p>
                                    </div>

                                    <div class="group">
                                        <p class="text-[9px] font-black text-gray-500 uppercase tracking-widest mb-3 group-hover:text-[#D4AF37] transition-colors">Expert dédié</p>
                                        <p id="recap-coiffeur" class="text-2xl font-black Outfit tracking-tight uppercase">—</p>
                                    </div>

                                    <div class="group">
                                        <p class="text-[9px] font-black text-gray-500 uppercase tracking-widest mb-3 group-hover:text-[#D4AF37] transition-colors">Horaires</p>
                                        <p id="recap-time" class="text-xl font-black Outfit tracking-tight uppercase">—</p>
                                    </div>

                                    <div class="pt-8 border-t border-white/10">
                                        <div class="flex justify-between items-end mb-12">
                                            <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Investissement</span>
                                            <span id="recap-price" class="text-5xl font-black text-[#D4AF37] Outfit tracking-tighter">—</span>
                                        </div>

                                        <button type="submit" id="submit-btn" disabled
                                                class="btn-premium w-full py-6 text-[11px] disabled:opacity-20 disabled:grayscale text-black">
                                            CONFIRMER LE RENDEZ-VOUS
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const serviceRadios = document.querySelectorAll('input[name="service_id"]');
            const coiffeurRadios = document.querySelectorAll('input[name="coiffeur_id"]');
            const dateInput = document.getElementById('appointment_date');
            const slotsGrid = document.getElementById('slots-grid');
            const finalTimeInput = document.getElementById('final_appointment_time');
            const submitBtn = document.getElementById('submit-btn');
            const slotBox = document.getElementById('slot-selection-box');

            const recapService = document.getElementById('recap-service');
            const recapCoiffeur = document.getElementById('recap-coiffeur');
            const recapPrice = document.getElementById('recap-price');
            const recapDuration = document.getElementById('recap-duration');
            const recapTime = document.getElementById('recap-time');

            function updateRecap() {
                const selectedService = document.querySelector('input[name="service_id"]:checked');
                const selectedCoiffeur = document.querySelector('input[name="coiffeur_id"]:checked');
                const selectedTime = finalTimeInput.value;

                if (selectedService) {
                    recapService.textContent = selectedService.dataset.name;
                    recapPrice.innerHTML = `${selectedService.dataset.price} <small class='text-xs'>CFA</small>`;
                    recapDuration.textContent = `${selectedService.dataset.duration} MINUTES DE PRÉCISION`;
                }

                if (selectedCoiffeur) {
                    recapCoiffeur.textContent = selectedCoiffeur.dataset.name;
                }

                if (selectedTime) {
                    const dateObj = new Date(selectedTime);
                    recapTime.textContent = dateObj.toLocaleDateString('fr-FR', { weekday: 'short', day: 'numeric', month: 'short' }) + ' @ ' + dateObj.toLocaleTimeString('fr-FR', { hour: '2-digit', minute: '2-digit' });
                    submitBtn.disabled = false;
                } else {
                    recapTime.textContent = 'En attente...';
                    submitBtn.disabled = true;
                }

                if (selectedService && selectedCoiffeur) {
                    slotBox.classList.remove('opacity-40', 'pointer-events-none');
                }
            }

            async function fetchAvailableSlots() {
                const serviceId = document.querySelector('input[name="service_id"]:checked')?.value;
                const coiffeurId = document.querySelector('input[name="coiffeur_id"]:checked')?.value;
                const date = dateInput.value;

                if (!serviceId || !coiffeurId || !date) return;

                slotsGrid.innerHTML = '<div class="col-span-full py-4 text-center"><span class="animate-pulse text-[10px] text-[#D4AF37] font-black uppercase tracking-widest italic">Analyse des disponibilités...</span></div>';

                try {
                    const response = await fetch(`{{ route('appointments.slots') }}?date=${date}&coiffeur_id=${coiffeurId}&service_id=${serviceId}`);
                    const slots = await response.json();

                    slotsGrid.innerHTML = '';
                    if (slots.length === 0) {
                        slotsGrid.innerHTML = '<p class="col-span-full text-[10px] font-black text-red-500 uppercase tracking-widest italic py-4 text-center">Indisponible ce jour</p>';
                        return;
                    }

                    slots.forEach(slot => {
                        const btn = document.createElement('button');
                        btn.type = 'button';
                        btn.className = 'py-4 px-2 rounded-xl bg-white/[0.03] border border-white/5 text-[10px] font-black text-gray-400 hover:border-[#D4AF37] hover:text-[#D4AF37] transition-all duration-300';
                        btn.textContent = slot.time;
                        btn.onclick = () => {
                            document.querySelectorAll('#slots-grid button').forEach(b => b.classList.remove('bg-[#D4AF37]', 'text-black', 'border-[#D4AF37]', 'shadow-[0_0_15px_rgba(212,175,55,0.3)]'));
                            btn.classList.add('bg-[#D4AF37]', 'text-black', 'border-[#D4AF37]', 'shadow-[0_0_15px_rgba(212,175,55,0.3)]');
                            finalTimeInput.value = slot.full_time;
                            updateRecap();
                        };
                        slotsGrid.appendChild(btn);
                    });
                } catch (e) {
                    slotsGrid.innerHTML = '<p class="text-red-500 text-[10px]">Erreur système.</p>';
                }
            }

            [...serviceRadios, ...coiffeurRadios].forEach(el => el.addEventListener('change', () => {
                updateRecap();
                if(dateInput.value) fetchAvailableSlots();
            }));
            dateInput.addEventListener('change', fetchAvailableSlots);
        });
    </script>
</x-app-layout>