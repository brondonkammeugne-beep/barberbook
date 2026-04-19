<x-app-layout>
    {{-- Admin Dashboard Header --}}
    <div class="bg-gradient-to-br from-[#0B0E14] to-[#050505] border-b border-[#D4AF37]/10 text-white relative overflow-hidden">
        <div class="absolute -top-40 -left-40 w-96 h-96 bg-[#D4AF37]/10 rounded-full blur-[100px] pointer-events-none"></div>
        <div class="max-w-7xl mx-auto px-6 py-12 relative z-10">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
                <div>
                    <h1 class="text-4xl font-black Outfit tracking-tighter uppercase">Tableau de Bord <span class="text-[#D4AF37]">Administrateur</span></h1>
                    <p class="text-gray-400 font-bold uppercase tracking-[0.2em] text-[10px] mt-2">Pilotage de votre salon de prestige</p>
                </div>
                <div class="flex gap-4">
                    <select id="periodSelector" class="px-4 py-2 rounded-lg bg-white/20 backdrop-blur-sm border border-white/30 text-white focus:outline-none focus:ring-2 focus:ring-white/50">
                        <option value="week" {{ $period === 'week' ? 'selected' : '' }}>Cette semaine</option>
                        <option value="month" {{ $period === 'month' ? 'selected' : '' }}>Ce mois</option>
                        <option value="year" {{ $period === 'year' ? 'selected' : '' }}>Cette année</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    @push('styles')
    <style>
        .fc .fc-toolbar-title { font-family: 'Outfit', sans-serif; font-weight: 900; font-size: 1.5rem; color: #fff; text-transform: uppercase; letter-spacing: -0.02em; }
        .fc .fc-button { border-radius: 10px; font-family: 'Inter', sans-serif; font-weight: 900; font-size: 10px; text-transform: uppercase; letter-spacing: 0.1em; padding: 0.6rem 1.2rem; transition: all 0.3s; background: rgba(255,255,255,0.05); border-color: rgba(255,255,255,0.1); color: #9ca3af !important; }
        .fc .fc-button:hover { background: rgba(212,175,55,0.1) !important; border-color: rgba(212,175,55,0.3) !important; color: #D4AF37 !important; }
        .fc .fc-button-primary:not(:disabled).fc-button-active { background: #D4AF37 !important; border-color: #D4AF37 !important; color: #000 !important; }
        .fc-theme-standard td, .fc-theme-standard th { border-color: rgba(255,255,255,0.05); }
        .fc .fc-timegrid-slot-label-cushion, .fc .fc-col-header-cell-cushion { color: #6b7280; font-size: 10px; font-weight: 900; text-transform: uppercase; }
        .fc-event { border-radius: 8px; padding: 4px 8px; font-size: 10px; font-weight: 900; border: none !important; cursor: pointer; }
        .fc-daygrid-body, .fc-timegrid-body { background: transparent; }
    </style>
    @endpush

    <div class="max-w-7xl mx-auto px-6 py-10 space-y-10">

        {{-- Message de succès --}}
        @if(session('success'))
            <div class="glass-card bg-emerald-500/10 border-emerald-500/20 p-5 flex items-center gap-4">
                <div class="w-8 h-8 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center font-black text-lg">✓</div>
                <p class="text-emerald-400 font-black uppercase tracking-widest text-xs">{{ session('success') }}</p>
            </div>
        @endif

        {{-- Stats rapides --}}
        @php
            $totalAppts    = $stats['totalAppointments'] ?? 0;
            $pendingAppts  = $stats['pendingAppointments'] ?? 0;
            $completedAppts= $stats['completedAppointments'] ?? 0;
            $revenue       = $stats['totalRevenue'] ?? 0;
        @endphp
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="glass-card p-8 flex items-center gap-6 bg-[#050505]/80 border-[#D4AF37]/10">
                <div class="w-16 h-16 rounded-3xl bg-[#D4AF37]/10 border border-[#D4AF37]/20 flex items-center justify-center text-3xl">📅</div>
                <div>
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-1">Total RDV</p>
                    <p class="text-4xl font-black text-white Outfit">{{ $totalAppts }}</p>
                </div>
            </div>
            <div class="glass-card p-8 flex items-center gap-6 bg-[#050505]/80 border-[#D4AF37]/10">
                <div class="w-16 h-16 rounded-3xl bg-amber-500/10 border border-amber-500/20 flex items-center justify-center text-3xl">⏳</div>
                <div>
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-1">En attente</p>
                    <p class="text-4xl font-black text-white Outfit">{{ $pendingAppts }}</p>
                </div>
            </div>
            <div class="glass-card p-8 flex items-center gap-6 bg-[#050505]/80 border-[#D4AF37]/10">
                <div class="w-16 h-16 rounded-3xl bg-emerald-500/10 border border-emerald-500/20 flex items-center justify-center text-3xl">✨</div>
                <div>
                    <p class="text-[10px] font-black text-gray-400 uppercase tracking-[0.2em] mb-1">Terminés</p>
                    <p class="text-4xl font-black text-white Outfit">{{ $completedAppts }}</p>
                </div>
            </div>
            <div class="glass-card p-8 flex items-center gap-6 bg-[#050505]/80 border-[#D4AF37]/20 relative overflow-hidden">
                <div class="absolute right-0 top-0 w-1 h-full bg-[#D4AF37]"></div>
                <div class="w-16 h-16 rounded-3xl bg-[#D4AF37]/20 flex items-center justify-center text-3xl">💰</div>
                <div>
                    <p class="text-[10px] font-black text-[#D4AF37] uppercase tracking-[0.2em] mb-1">Revenus</p>
                    <p class="text-3xl font-black text-white Outfit">{{ number_format($revenue, 0, ',', ' ') }} <span class="text-xs text-gray-400">CFA</span></p>
                </div>
            </div>
        </div>

        {{-- Liens rapides admin --}}
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <a href="{{ route('admin.coiffeurs.index') }}" class="glass-card p-6 bg-[#050505]/80 border-[#D4AF37]/10 hover:border-[#D4AF37]/30 transition group text-center">
                <p class="text-2xl mb-2">✂️</p>
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest group-hover:text-[#D4AF37] transition">Gérer Experts</p>
            </a>
            <a href="{{ route('services.index') }}" class="glass-card p-6 bg-[#050505]/80 border-[#D4AF37]/10 hover:border-[#D4AF37]/30 transition group text-center">
                <p class="text-2xl mb-2">💈</p>
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest group-hover:text-[#D4AF37] transition">Gérer Services</p>
            </a>
            <a href="{{ route('admin.users.index') }}" class="glass-card p-6 bg-[#050505]/80 border-[#D4AF37]/10 hover:border-[#D4AF37]/30 transition group text-center">
                <p class="text-2xl mb-2">👥</p>
                <p class="text-[10px] font-black text-gray-400 uppercase tracking-widest group-hover:text-[#D4AF37] transition">Gérer Clients</p>
            </a>
            <a href="{{ route('appointments.create') }}" class="glass-card p-6 bg-[#D4AF37]/10 border-[#D4AF37]/30 hover:bg-[#D4AF37]/20 transition group text-center">
                <p class="text-2xl mb-2">➕</p>
                <p class="text-[10px] font-black text-[#D4AF37] uppercase tracking-widest">Nouveau RDV</p>
            </a>
        </div>

        {{-- Rendez-vous récents --}}
        <div class="glass-card bg-[#050505]/80 border-[#D4AF37]/10 overflow-hidden">
            <div class="p-6 border-b border-white/5 flex items-center justify-between">
                <h3 class="text-white font-black uppercase tracking-[0.2em] text-sm">Rendez-vous Récents</h3>
                <span class="text-[10px] font-black text-[#D4AF37] uppercase tracking-widest">{{ $stats['pendingAppointments'] }} en attente</span>
            </div>
            <div class="divide-y divide-white/5">
                @forelse($recentAppointments as $appointment)
                    <div class="flex items-center justify-between p-5 hover:bg-white/[0.02] transition">
                        <div class="flex items-center gap-4">
                            <div class="w-10 h-10 rounded-xl bg-[#D4AF37]/10 border border-[#D4AF37]/20 flex items-center justify-center font-black text-[#D4AF37]">
                                {{ strtoupper(substr($appointment->user->name ?? 'C', 0, 1)) }}
                            </div>
                            <div>
                                <p class="font-black text-white text-sm">{{ $appointment->user->name ?? '—' }}</p>
                                <p class="text-[10px] text-gray-500 font-bold uppercase tracking-widest">{{ $appointment->service->name ?? '—' }} · {{ \Carbon\Carbon::parse($appointment->appointment_time)->format('d/m/Y H:i') }}</p>
                            </div>
                        </div>
                        @php
                            $sc = [
                                'pending'   => 'bg-amber-500/10 text-amber-400 border-amber-500/20',
                                'confirmed' => 'bg-emerald-500/10 text-emerald-400 border-emerald-500/20',
                                'completed' => 'bg-blue-500/10 text-blue-400 border-blue-500/20',
                                'cancelled' => 'bg-red-500/10 text-red-400 border-red-500/20',
                            ][$appointment->status] ?? 'bg-gray-500/10 text-gray-400';
                        @endphp
                        <span class="px-3 py-1 rounded-full text-[9px] font-black uppercase tracking-widest border {{ $sc }}">
                            {{ $appointment->status }}
                        </span>
                    </div>
                @empty
                    <div class="p-10 text-center text-gray-600 text-xs font-black uppercase tracking-widest">Aucun rendez-vous récent</div>
                @endforelse
            </div>
        </div>

        {{-- Calendrier --}}
        <div class="glass-card overflow-hidden bg-[#050505]/80 border-[#D4AF37]/10">
            <div class="p-6 border-b border-white/5 flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                <div>
                    <h3 class="text-white font-black uppercase tracking-[0.2em] text-sm">Agenda du Salon</h3>
                    <p class="text-[10px] font-black text-gray-500 uppercase tracking-widest mt-1">Cliquez sur un rendez-vous pour gérer son statut</p>
                </div>
                <div class="flex flex-wrap gap-3">
                    <span class="flex items-center gap-2 text-[9px] font-black uppercase text-amber-400 bg-amber-500/10 px-4 py-2 rounded-full border border-amber-500/20">
                        <span class="w-2 h-2 rounded-full bg-amber-400 animate-pulse"></span> En attente
                    </span>
                    <span class="flex items-center gap-2 text-[9px] font-black uppercase text-emerald-400 bg-emerald-500/10 px-4 py-2 rounded-full border border-emerald-500/20">
                        <span class="w-2 h-2 rounded-full bg-emerald-400"></span> Confirmé
                    </span>
                    <span class="flex items-center gap-2 text-[9px] font-black uppercase text-indigo-400 bg-indigo-500/10 px-4 py-2 rounded-full border border-indigo-500/20">
                        <span class="w-2 h-2 rounded-full bg-indigo-400"></span> Terminé
                    </span>
                </div>
            </div>
            <div class="p-6">
                <div id="calendar"></div>
            </div>
        </div>

        {{-- Modal détails RDV --}}
        <div id="eventModal" class="fixed inset-0 z-[100] flex items-center justify-center p-4 bg-black/70 hidden backdrop-blur-md">
            <div class="glass-card bg-[#0B0E14] w-full max-w-lg overflow-hidden transform transition-all scale-95 opacity-0 border-[#D4AF37]/20 shadow-2xl" id="modalContent">
                <div class="bg-[#050505] p-8 relative border-b border-white/5">
                    <button onclick="closeModal()" class="absolute top-6 right-6 text-gray-500 hover:text-white transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                    <div id="modalStatusBadge" class="inline-block px-4 py-1.5 rounded-full text-[9px] font-black uppercase tracking-[0.3em] mb-4 border"></div>
                    <h4 id="modalTitle" class="text-3xl Outfit tracking-tighter font-black uppercase text-white">--</h4>
                    <p class="text-[10px] font-black text-[#D4AF37] uppercase tracking-[0.4em] mt-1">Dossier Client Privilège</p>
                </div>
                <div class="p-8 space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="p-4 bg-white/[0.02] rounded-2xl border border-white/5">
                            <p class="text-[9px] font-black text-gray-500 uppercase tracking-widest mb-1">✂️ Prestation</p>
                            <p id="modalService" class="font-black text-white text-sm">--</p>
                        </div>
                        <div class="p-4 bg-white/[0.02] rounded-2xl border border-white/5">
                            <p class="text-[9px] font-black text-gray-500 uppercase tracking-widest mb-1">👤 Expert</p>
                            <p id="modalCoiffeur" class="font-black text-white text-sm">--</p>
                        </div>
                    </div>
                    <div class="p-4 bg-white/[0.02] rounded-2xl border border-white/5">
                        <p class="text-[9px] font-black text-gray-500 uppercase tracking-widest mb-1">⏰ Date & Heure</p>
                        <p id="modalTime" class="font-black text-white text-sm">--</p>
                    </div>
                    <div class="pt-4 flex gap-3" id="modalActions"></div>
                </div>
            </div>
        </div>

    </div>

    @push('scripts')
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/index.global.min.js'></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const csrfToken = '{{ csrf_token() }}';
            const modal = document.getElementById('eventModal');
            const modalContent = document.getElementById('modalContent');

            // ─── Calendrier ───────────────────────────────────────────
            var calendar = new FullCalendar.Calendar(document.getElementById('calendar'), {
                initialView: 'timeGridWeek',
                locale: 'fr',
                headerToolbar: { left: 'prev,next today', center: 'title', right: 'dayGridMonth,timeGridWeek,timeGridDay' },
                slotMinTime: '08:00:00',
                slotMaxTime: '20:00:00',
                allDaySlot: false,
                firstDay: 1,
                events: "{{ route('admin.appointments.events') }}",
                eventClick: function(info) { showEventDetails(info.event); },
                height: 'auto',
                nowIndicator: true,
                dayHeaderFormat: { weekday: 'short', day: 'numeric' },
                slotDuration: '00:30:00',
            });
            calendar.render();

            // ─── Changement de statut via fetch AJAX ──────────────────
            window.changeStatus = async function(appointmentId, newStatus, confirmMsg) {
                if (confirmMsg && !confirm(confirmMsg)) return;
                const btn = event.target.closest('button');
                const orig = btn.innerHTML;
                btn.disabled = true;
                btn.innerHTML = '<span class="animate-pulse">…</span>';
                try {
                    const res = await fetch(`/admin/appointments/${appointmentId}/status`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify({ status: newStatus, _method: 'PATCH' }),
                    });
                    if (res.ok) {
                        closeModal();
                        calendar.refetchEvents();
                        showToast('Statut mis à jour avec succès !', 'success');
                    } else {
                        const d = await res.json().catch(() => ({}));
                        showToast(d.message || 'Erreur serveur.', 'error');
                        btn.disabled = false; btn.innerHTML = orig;
                    }
                } catch(e) {
                    showToast('Erreur réseau.', 'error');
                    btn.disabled = false; btn.innerHTML = orig;
                }
            };

            // ─── Toast ────────────────────────────────────────────────
            window.showToast = function(msg, type) {
                const t = document.createElement('div');
                t.className = `fixed bottom-8 right-8 z-[999] px-8 py-4 ${type==='success'?'bg-emerald-500':'bg-red-500'} text-white text-xs font-black uppercase tracking-widest rounded-2xl shadow-2xl transition-all duration-500 opacity-0`;
                t.innerText = msg;
                document.body.appendChild(t);
                setTimeout(() => t.classList.replace('opacity-0','opacity-100'), 10);
                setTimeout(() => { t.classList.replace('opacity-100','opacity-0'); setTimeout(() => t.remove(), 500); }, 3000);
            };

            // ─── Afficher détails RDV ─────────────────────────────────
            window.showEventDetails = function(event) {
                const props = event.extendedProps;
                const id = event.id;

                document.getElementById('modalTitle').innerText = props.client;
                document.getElementById('modalService').innerText = props.service;
                document.getElementById('modalCoiffeur').innerText = props.coiffeur;
                document.getElementById('modalTime').innerText = event.start.toLocaleString('fr-FR', {
                    weekday: 'long', day: 'numeric', month: 'long', hour: '2-digit', minute: '2-digit'
                });

                const badge = document.getElementById('modalStatusBadge');
                badge.innerText = props.status;
                badge.className = "inline-block px-4 py-1.5 rounded-full text-[9px] font-black uppercase tracking-[0.3em] mb-4 border ";
                if      (props.status === 'pending')   badge.className += "bg-amber-500/10 text-amber-400 border-amber-500/20";
                else if (props.status === 'confirmed') badge.className += "bg-emerald-500/10 text-emerald-400 border-emerald-500/20";
                else if (props.status === 'completed') badge.className += "bg-blue-500/10 text-blue-400 border-blue-500/20";
                else                                   badge.className += "bg-red-500/10 text-red-400 border-red-500/20";

                const actions = document.getElementById('modalActions');
                actions.innerHTML = '';

                if (props.status === 'pending') {
                    actions.innerHTML += `<button onclick="changeStatus('${id}','confirmed')" class="flex-1 bg-[#D4AF37] hover:bg-[#B8860B] text-black font-black py-4 rounded-xl text-[10px] uppercase tracking-[0.2em] transition">✓ Confirmer</button>`;
                } else if (props.status === 'confirmed') {
                    actions.innerHTML += `<button onclick="changeStatus('${id}','completed')" class="flex-1 bg-emerald-500 hover:bg-emerald-600 text-white font-black py-4 rounded-xl text-[10px] uppercase tracking-[0.2em] transition">✓ Finaliser</button>`;
                }

                if (props.status !== 'cancelled' && props.status !== 'completed') {
                    actions.innerHTML += `<button onclick="changeStatus('${id}','cancelled','Confirmer l\\'annulation de ce rendez-vous ?')" class="flex-1 bg-red-500/10 hover:bg-red-500 text-red-400 hover:text-white font-black py-4 rounded-xl text-[10px] uppercase tracking-[0.2em] transition border border-red-500/20">✕ Annuler</button>`;
                }

                modal.classList.remove('hidden');
                setTimeout(() => {
                    modalContent.classList.remove('scale-95', 'opacity-0');
                    modalContent.classList.add('scale-100', 'opacity-100');
                }, 10);
            };

            window.closeModal = function() {
                modalContent.classList.add('scale-95', 'opacity-0');
                modalContent.classList.remove('scale-100', 'opacity-100');
                setTimeout(() => modal.classList.add('hidden'), 300);
            };

            modal.onclick = function(e) { if (e.target === modal) closeModal(); };

            document.getElementById('periodSelector').addEventListener('change', function() {
                window.location.href = '/admin/dashboard?period=' + this.value;
            });
        });
    </script>
    @endpush
</x-app-layout>