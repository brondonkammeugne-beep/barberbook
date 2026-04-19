<x-app-layout>
    <div class="min-h-screen bg-[#020617] py-20">
        <div class="max-w-5xl mx-auto px-6">

            {{-- Header --}}
            <div class="mb-16 reveal">
                <h2 class="text-[10px] font-black uppercase tracking-[0.8em] text-[#D4AF37] mb-4">Historique Personnel</h2>
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-6">
                    <h1 class="text-5xl md:text-7xl text-white Outfit tracking-tighter uppercase font-black leading-none italic">
                        MES <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#D4AF37] to-[#B8860B]">SÉANCES</span>
                    </h1>
                    <a href="{{ route('appointments.create') }}"
                       class="btn-premium px-8 py-4 text-[10px] whitespace-nowrap text-black self-start md:self-auto">
                        + RÉSERVER UNE SÉANCE
                    </a>
                </div>
            </div>

            {{-- Messages flash --}}
            @if(session('success'))
                <div class="mb-10 p-5 glass-card bg-emerald-500/10 border-emerald-500/20 flex items-center gap-4 reveal">
                    <div class="w-8 h-8 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center font-black text-lg">✓</div>
                    <p class="text-emerald-400 font-black uppercase tracking-widest text-xs">{{ session('success') }}</p>
                </div>
            @endif

            {{-- Filtres statuts --}}
            @php
                $total     = $appointments->count();
                $pending   = $appointments->where('status', 'pending')->count();
                $confirmed = $appointments->where('status', 'confirmed')->count();
                $completed = $appointments->where('status', 'completed')->count();
                $cancelled = $appointments->where('status', 'cancelled')->count();
            @endphp
            <div class="flex flex-wrap gap-4 mb-12 reveal">
                <div class="flex items-center gap-3 px-5 py-3 rounded-2xl bg-white/[0.03] border border-white/5">
                    <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Total</span>
                    <span class="text-xl font-black text-white Outfit">{{ $total }}</span>
                </div>
                <div class="flex items-center gap-3 px-5 py-3 rounded-2xl bg-[#D4AF37]/5 border border-[#D4AF37]/20">
                    <span class="w-2 h-2 rounded-full bg-[#D4AF37] animate-pulse"></span>
                    <span class="text-[10px] font-black text-[#D4AF37] uppercase tracking-widest">En attente</span>
                    <span class="text-xl font-black text-[#D4AF37] Outfit">{{ $pending }}</span>
                </div>
                <div class="flex items-center gap-3 px-5 py-3 rounded-2xl bg-emerald-500/5 border border-emerald-500/20">
                    <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                    <span class="text-[10px] font-black text-emerald-400 uppercase tracking-widest">Confirmés</span>
                    <span class="text-xl font-black text-emerald-400 Outfit">{{ $confirmed }}</span>
                </div>
                <div class="flex items-center gap-3 px-5 py-3 rounded-2xl bg-indigo-500/5 border border-indigo-500/20">
                    <span class="w-2 h-2 rounded-full bg-indigo-400"></span>
                    <span class="text-[10px] font-black text-indigo-400 uppercase tracking-widest">Terminés</span>
                    <span class="text-xl font-black text-indigo-400 Outfit">{{ $completed }}</span>
                </div>
            </div>

            {{-- Liste des rendez-vous --}}
            @forelse($appointments as $appointment)
                @php
                    $statusConfig = [
                        'pending'   => ['label' => 'En attente', 'dot' => 'bg-[#D4AF37] animate-pulse', 'badge' => 'bg-[#D4AF37]/10 text-[#D4AF37] border-[#D4AF37]/30'],
                        'confirmed' => ['label' => 'Confirmé',   'dot' => 'bg-emerald-400',              'badge' => 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20'],
                        'completed' => ['label' => 'Terminé',    'dot' => 'bg-indigo-400',               'badge' => 'bg-indigo-500/10 text-indigo-400 border-indigo-500/20'],
                        'cancelled' => ['label' => 'Annulé',     'dot' => 'bg-red-500',                  'badge' => 'bg-red-500/10 text-red-400 border-red-500/20'],
                    ];
                    $sc = $statusConfig[$appointment->status] ?? $statusConfig['pending'];
                    $time = \Carbon\Carbon::parse($appointment->appointment_time);
                @endphp

                <div class="reveal glass-card bg-white/[0.02] border-white/5 hover:border-[#D4AF37]/20 hover:bg-white/[0.04] transition-all duration-500 mb-6 group">
                    <div class="flex flex-col md:flex-row items-start md:items-center gap-6 p-8">

                        {{-- Date --}}
                        <div class="w-20 h-20 rounded-3xl bg-[#D4AF37]/5 border border-[#D4AF37]/20 flex flex-col items-center justify-center shrink-0 group-hover:bg-[#D4AF37]/10 transition-colors">
                            <span class="text-[9px] font-black text-[#D4AF37] uppercase tracking-widest">{{ $time->translatedFormat('M') }}</span>
                            <span class="text-3xl font-black text-white Outfit leading-none">{{ $time->format('d') }}</span>
                            <span class="text-[9px] font-black text-gray-500 uppercase">{{ $time->format('Y') }}</span>
                        </div>

                        {{-- Infos --}}
                        <div class="flex-1 min-w-0">
                            <div class="flex flex-wrap items-center gap-3 mb-2">
                                <h3 class="text-xl font-black text-white Outfit uppercase tracking-tight">
                                    {{ $appointment->service->name ?? 'Service supprimé' }}
                                </h3>
                                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-[0.15em] border {{ $sc['badge'] }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $sc['dot'] }}"></span>
                                    {{ $sc['label'] }}
                                </span>
                            </div>
                            <div class="flex flex-wrap gap-5 text-[10px] font-black text-gray-500 uppercase tracking-widest">
                                <span class="flex items-center gap-2">
                                    <svg class="w-3.5 h-3.5 text-[#D4AF37]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                    {{ $time->format('H:i') }}
                                </span>
                                <span class="flex items-center gap-2">
                                    <svg class="w-3.5 h-3.5 text-[#D4AF37]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                    {{ $appointment->coiffeur->name ?? 'Expert non assigné' }}
                                </span>
                                @if($appointment->service)
                                    <span class="flex items-center gap-2">
                                        <svg class="w-3.5 h-3.5 text-[#D4AF37]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/></svg>
                                        {{ number_format($appointment->service->price, 0, ',', ' ') }} CFA
                                    </span>
                                    <span class="flex items-center gap-2">
                                        <svg class="w-3.5 h-3.5 text-[#D4AF37]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                                        {{ $appointment->service->duration_minutes }} min
                                    </span>
                                @endif
                            </div>
                            @if($appointment->comment)
                                <p class="mt-3 text-xs text-gray-600 italic font-medium">"{{ $appointment->comment }}"</p>
                            @endif
                        </div>

                        {{-- Actions --}}
                        <div class="flex flex-col gap-3 shrink-0">
                            @if($appointment->status === 'completed' && !$appointment->review)
                                <button onclick="openReviewModal({{ $appointment->id }}, '{{ $appointment->service->name ?? '' }}', '{{ $appointment->coiffeur->name ?? '' }}')"
                                        class="px-6 py-3 bg-[#D4AF37]/10 hover:bg-[#D4AF37] text-[#D4AF37] hover:text-black text-[9px] font-black uppercase tracking-widest rounded-xl transition-all border border-[#D4AF37]/30 hover:border-[#D4AF37] whitespace-nowrap">
                                    ★ NOTER
                                </button>
                            @endif

                            @if(in_array($appointment->status, ['pending', 'confirmed']))
                                <form action="{{ route('appointments.destroy', $appointment) }}" method="POST"
                                      onsubmit="return confirm('Confirmer l\'annulation de ce rendez-vous ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="w-full px-6 py-3 bg-red-500/5 hover:bg-red-500/20 text-red-500 text-[9px] font-black uppercase tracking-widest rounded-xl transition-all border border-red-500/10 hover:border-red-500/30 whitespace-nowrap">
                                        ANNULER
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="reveal glass-card p-24 text-center bg-transparent border-dashed border-white/10">
                    <div class="w-20 h-20 rounded-3xl bg-[#D4AF37]/5 border border-[#D4AF37]/20 flex items-center justify-center mx-auto mb-8">
                        <svg class="w-10 h-10 text-[#D4AF37] opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                        </svg>
                    </div>
                    <p class="text-gray-600 font-black uppercase tracking-[0.4em] text-[10px] mb-10">
                        Aucune séance planifiée pour le moment
                    </p>
                    <a href="{{ route('appointments.create') }}"
                       class="btn-premium px-10 py-5 text-[10px] text-black">
                        RÉSERVER MA PREMIÈRE SÉANCE
                    </a>
                </div>
            @endforelse

        </div>
    </div>

    {{-- Modal Avis --}}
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
                            <label for="star{{ $i }}" class="text-4xl cursor-pointer text-[#151921] hover:text-[#B8860B] transition-all">★</label>
                        @endfor
                    </div>
                    <div class="mb-8">
                        <textarea name="comment" rows="3"
                                  class="w-full bg-[#050505] border border-white/5 focus:border-[#D4AF37] focus:ring-0 text-white rounded-xl p-5 text-sm transition-all placeholder:text-gray-700 resize-none"
                                  placeholder="Comment s'est passée votre séance ?"></textarea>
                    </div>
                    <div class="flex gap-4">
                        <button type="button" onclick="closeReviewModal()"
                                class="flex-1 px-6 py-4 border border-white/5 rounded-xl text-[9px] font-black text-gray-500 uppercase tracking-widest hover:bg-white/5 transition-all">
                            ANNULER
                        </button>
                        <button type="submit" class="flex-1 btn-premium px-6 py-4 text-black">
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
            document.getElementById('reviewCoiffeur').innerText = 'AVEC ' + coiffeurName;
            document.getElementById('reviewModal').classList.remove('hidden');
        }
        function closeReviewModal() {
            document.getElementById('reviewModal').classList.add('hidden');
        }
    </script>
</x-app-layout>
