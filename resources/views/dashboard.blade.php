<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between reveal">
            <h2 class="font-black text-4xl text-white Outfit uppercase tracking-tighter">
                Espace <span class="text-[#D4AF37]">Privé</span>
            </h2>
            <div class="hidden md:flex items-center gap-4 px-4 py-2 bg-[#D4AF37]/5 border border-[#D4AF37]/10 rounded-full shadow-[0_0_15px_rgba(212,175,55,0.1)]">
                <span class="text-[9px] font-black text-[#D4AF37] uppercase tracking-[0.4em]">Membre Elite</span>
                <span class="relative flex h-2 w-2">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-[#D4AF37] opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-[#D4AF37]"></span>
                </span>
            </div>
        </div>
    </x-slot>

    <div class="py-12 bg-[#050505] min-h-screen">
        <div class="max-w-7xl mx-auto px-6 lg:px-12">
            
            {{-- Welcome Quick Action Card --}}
            <div class="reveal glass-card p-12 bg-gradient-to-br from-[#0B0E14] to-[#050505] border-white/5 mb-12 relative overflow-hidden group">
                {{-- Effet de lumière dynamique --}}
                <div class="absolute top-0 right-0 w-96 h-96 bg-[#D4AF37]/5 rounded-full blur-[100px] -translate-y-1/2 translate-x-1/2 group-hover:bg-[#D4AF37]/10 transition-all duration-700"></div>
                
                <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-8">
                    <div>
                        <h3 class="text-3xl font-black text-white Outfit uppercase tracking-tight mb-2">Ravi de vous revoir, {{ Auth::user()->name }}</h3>
                        <p class="text-gray-500 text-xs font-bold uppercase tracking-widest">Votre prochain fauteuil vous attend chez <span class="text-[#D4AF37]">BarberBook</span>.</p>
                    </div>
                    <a href="{{ route('appointments.create') }}" class="btn-premium px-10 py-5 text-[10px] whitespace-nowrap shadow-[#D4AF37]/20 text-black">
                        RÉSERVER UNE PRESTATION
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
                
                {{-- Main Content: Appointments --}}
                <div class="lg:col-span-2 space-y-8">
                    <div class="flex items-center gap-4 mb-4">
                        <h4 class="text-[10px] font-black text-[#D4AF37] uppercase tracking-[0.6em]">Vos Rendez-vous</h4>
                        <div class="h-px flex-1 bg-white/5"></div>
                    </div>

                    @if($appointments->isEmpty())
                        <div class="reveal glass-card p-20 text-center bg-transparent border-dashed border-white/10">
                            <div class="w-16 h-16 bg-white/5 rounded-full flex items-center justify-center mx-auto mb-6">
                                <span class="text-3xl opacity-40">📅</span>
                            </div>
                            <p class="text-gray-500 font-black uppercase tracking-[0.3em] text-[10px]">Aucune réservation active pour le moment</p>
                        </div>
                    @else
                        @foreach($appointments as $appointment)
                        <div class="reveal glass-card p-6 bg-white/5 hover:bg-white/[0.08] transition-all border-white/5 hover:border-[#D4AF37]/30">
                            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-6">
                                <div class="flex items-center gap-6">
                                    <div class="w-16 h-16 rounded-2xl bg-[#D4AF37]/5 flex flex-col items-center justify-center border border-[#D4AF37]/20 shadow-inner">
                                        <span class="text-[9px] font-black text-[#D4AF37] uppercase">{{ \Carbon\Carbon::parse($appointment->appointment_time)->translatedFormat('M') }}</span>
                                        <span class="text-2xl font-black text-white Outfit">{{ \Carbon\Carbon::parse($appointment->appointment_time)->format('d') }}</span>
                                    </div>
                                    <div>
                                        <h4 class="text-lg font-black text-white Outfit uppercase tracking-tight">{{ $appointment->service->name }}</h4>
                                        <div class="flex items-center gap-3 mt-1">
                                            <span class="text-[10px] font-bold text-gray-500 uppercase tracking-widest">
                                                {{ \Carbon\Carbon::parse($appointment->appointment_time)->format('H:i') }} • Avec <span class="text-gray-300">{{ $appointment->coiffeur->name ?? 'Expert Barber' }}</span>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="flex items-center gap-4 w-full md:w-auto justify-between md:justify-end">
                                    @if($appointment->status === 'completed' && !$appointment->review)
                                        <button onclick="openReviewModal({{ $appointment->id }}, '{{ $appointment->service->name }}', '{{ $appointment->coiffeur->name }}')" 
                                                class="px-5 py-2.5 bg-white/5 hover:bg-[#D4AF37] text-white hover:text-black text-[9px] font-black uppercase tracking-widest rounded-xl transition-all border border-white/10 hover:border-[#D4AF37]">
                                            NOTER L'EXPÉRIENCE
                                        </button>
                                    @endif

                                    <span class="inline-flex items-center px-4 py-1.5 rounded-full text-[9px] font-black uppercase tracking-[0.2em] border
                                        {{ $appointment->status === 'confirmed' ? 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20' : '' }}
                                        {{ $appointment->status === 'pending' ? 'bg-[#D4AF37]/10 text-[#D4AF37] border-[#D4AF37]/30' : '' }}
                                        {{ $appointment->status === 'completed' ? 'bg-white/5 text-gray-400 border-white/10' : '' }}
                                        {{ $appointment->status === 'cancelled' ? 'bg-red-500/10 text-red-500 border-red-500/20' : '' }}">
                                        @if($appointment->status === 'confirmed') <span class="w-1.5 h-1.5 rounded-full bg-emerald-400 animate-pulse mr-2"></span> @endif
                                        {{ $appointment->status }}
                                    </span>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    @endif
                </div>

                {{-- Sidebar Stats --}}
                <div class="space-y-8">
                    <div class="flex items-center gap-4 mb-4">
                        <h4 class="text-[10px] font-black text-[#D4AF37] uppercase tracking-[0.6em]">Statut Elite</h4>
                        <div class="h-px flex-1 bg-white/5"></div>
                    </div>

                    <div class="reveal glass-card p-8 bg-gradient-to-br from-[#0B0E14] to-[#050505] border-[#D4AF37]/20 relative overflow-hidden">
                        <div class="absolute -bottom-10 -right-10 w-40 h-40 bg-[#D4AF37]/10 rounded-full blur-3xl"></div>
                        <div class="relative z-10">
                            <span class="text-[9px] font-black text-gray-400 uppercase tracking-[0.4em] mb-4 block">Points de Fidélité</span>
                            <div class="flex items-end gap-2 mb-6">
                                <span class="text-5xl font-black gold-gradient-text Outfit">850</span>
                                <span class="text-[#D4AF37] font-bold text-sm mb-2 uppercase tracking-widest">Pts</span>
                            </div>
                            <div class="w-full h-1.5 bg-[#151921] rounded-full overflow-hidden mb-4 border border-white/5">
                                <div class="w-[85%] h-full bg-gradient-to-r from-[#B8860B] to-[#D4AF37] shadow-[0_0_15px_rgba(212,175,55,0.5)]"></div>
                            </div>
                            <p class="text-[9px] text-gray-500 font-bold uppercase tracking-widest italic">150 pts avant le grade Platinum</p>
                        </div>
                    </div>

                    <div class="reveal glass-card p-8 border-white/5 bg-white/[0.02]">
                        <h5 class="text-[10px] font-black text-white uppercase tracking-[0.2em] mb-4">Conciergerie</h5>
                        <p class="text-[11px] text-gray-500 font-medium leading-relaxed mb-6">
                            Un Maître Barbier est prêt à répondre à vos demandes personnalisées 24/7.
                        </p>
                        <a href="#" class="inline-block text-[9px] font-black text-[#D4AF37] uppercase tracking-[0.3em] hover:text-white transition-all group">
                            Contacter l'expert <span class="inline-block group-hover:translate-x-2 transition-transform">→</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Review Modal : L'effet "Glass" Pro --}}
    <div id="reviewModal" class="fixed inset-0 z-[100] hidden">
        <div class="absolute inset-0 bg-black/80 backdrop-blur-md" onclick="closeReviewModal()"></div>
        <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-lg px-4">
            <div class="glass-card p-10 bg-[#0B0E14] border-[#D4AF37]/20 shadow-[0_30px_60px_-15px_rgba(212,175,55,0.15)]">
                <div class="text-center mb-8">
                    <p class="text-[9px] font-black text-[#D4AF37] uppercase tracking-[0.5em] mb-3">Votre Verdict</p>
                    <h3 class="text-2xl font-black text-white Outfit uppercase tracking-tight" id="reviewService">SERVICE</h3>
                    <p class="text-[10px] text-gray-500 font-bold uppercase tracking-widest mt-2" id="reviewCoiffeur"></p>
                </div>

                <form action="{{ route('reviews.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="appointment_id" id="modalAppointmentId">
                    
                    <div class="flex justify-center gap-3 mb-8">
                        @for($i = 1; $i <= 5; $i++)
                            <input type="radio" name="rating" value="{{ $i }}" id="star{{ $i }}" class="hidden peer" required>
                            <label for="star{{ $i }}" class="text-4xl cursor-pointer text-[#151921] peer-checked:text-[#D4AF37] hover:text-[#B8860B] transition-all drop-shadow-md">★</label>
                        @endfor
                    </div>

                    <div class="mb-8">
                        <textarea name="comment" rows="3" 
                                  class="w-full bg-[#050505] border-white/5 focus:border-[#D4AF37] focus:ring-4 focus:ring-[#D4AF37]/10 text-white rounded-xl p-5 text-sm transition-all placeholder:text-gray-700"
                                  placeholder="Comment s'est passée votre séance ?"></textarea>
                    </div>

                    <div class="flex gap-4">
                        <button type="button" onclick="closeReviewModal()" class="flex-1 px-6 py-4 border border-white/5 rounded-xl text-[9px] font-black text-gray-500 uppercase tracking-widest hover:bg-white/5 hover:text-white transition-all">
                            ANNULER
                        </button>
                        <button type="submit" class="flex-1 btn-premium px-6 py-4 shadow-none">
                            PUBLIER
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function openReviewModal(appointmentId, serviceName, coiffeurName) {
            document.getElementById('modalAppointmentId').value = appointmentId;
            document.getElementById('reviewService').innerText = serviceName;
            document.getElementById('reviewCoiffeur').innerText = "AVEC " + coiffeurName;
            document.getElementById('reviewModal').classList.remove('hidden');
        }

        function closeReviewModal() {
            document.getElementById('reviewModal').classList.add('hidden');
        }
    </script>
</x-app-layout>