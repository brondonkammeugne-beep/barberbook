<x-app-layout>
    <div class="bg-gradient-to-br from-[#0B0E14] to-[#050505] min-h-screen py-12">
        <div class="max-w-4xl mx-auto px-6 lg:px-8">
            {{-- Header --}}
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 mb-12">
                <div>
                    <h1 class="text-4xl font-black Outfit tracking-tighter uppercase text-white">Centre de <span class="text-[#D4AF37]">Notifications</span></h1>
                    <p class="text-gray-500 font-bold uppercase tracking-[0.2em] text-[10px] mt-2">Restez informé de votre activité chez L'Obsidienne</p>
                </div>
                
                @if($notifications->count() > 0)
                    <button onclick="markAllAsRead()" class="px-6 py-3 bg-white/5 border border-white/10 rounded-xl text-[10px] font-black uppercase tracking-widest text-[#D4AF37] hover:bg-[#D4AF37] hover:text-black transition-all duration-500 shadow-lg">
                        Tout marquer comme lu
                    </button>
                @endif
            </div>

            {{-- Notifications List --}}
            <div class="space-y-4">
                @forelse($notifications as $notification)
                    <div id="notification-{{ $notification->id }}" 
                         class="glass-card bg-[#0f172a]/40 border-white/5 p-6 transition-all duration-500 hover:border-[#D4AF37]/30 group relative overflow-hidden {{ $notification->read_at ? 'opacity-60' : '' }}">
                        
                        {{-- Background Glow --}}
                        <div class="absolute -right-20 -top-20 w-40 h-40 bg-[#D4AF37]/5 rounded-full blur-3xl opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>

                        <div class="flex gap-6 relative z-10">
                            {{-- Icon --}}
                            <div class="shrink-0">
                                <div class="w-14 h-14 rounded-2xl flex items-center justify-center border transition-all duration-500
                                    @if(($notification->data['type'] ?? '') === 'warning') bg-red-500/10 border-red-500/20 text-red-500 @elseif(($notification->data['type'] ?? '') === 'success') bg-emerald-500/10 border-emerald-500/20 text-emerald-500 @else bg-[#D4AF37]/10 border-[#D4AF37]/20 text-[#D4AF37] @endif">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        @if(($notification->data['type'] ?? '') === 'warning')
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                                        @else
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        @endif
                                    </svg>
                                </div>
                            </div>

                            {{-- Content --}}
                            <div class="flex-1">
                                <div class="flex items-start justify-between mb-2">
                                    <h3 class="text-lg font-black text-white Outfit uppercase tracking-tight">{{ $notification->data['title'] ?? 'Notification' }}</h3>
                                    <span class="text-[9px] font-black text-gray-600 uppercase tracking-widest">{{ $notification->created_at->diffForHumans() }}</span>
                                </div>
                                <p class="text-sm text-gray-400 font-medium leading-relaxed mb-4">{{ $notification->data['message'] ?? '' }}</p>
                                
                                <div class="flex items-center gap-4">
                                    @if(!$notification->read_at)
                                        <button onclick="markAsRead('{{ $notification->id }}')" class="text-[10px] font-black uppercase tracking-widest text-[#D4AF37] hover:underline transition">
                                            Marquer comme lu
                                        </button>
                                    @endif
                                    <button onclick="deleteNotification('{{ $notification->id }}')" class="text-[10px] font-black uppercase tracking-widest text-red-500/50 hover:text-red-500 transition">
                                        Supprimer
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="glass-card bg-[#0f172a]/40 border-dashed border-white/10 p-20 text-center">
                        <div class="w-20 h-20 bg-white/5 rounded-full flex items-center justify-center mx-auto mb-6">
                            <svg class="w-10 h-10 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-black text-white Outfit uppercase tracking-tighter mb-2">Silence Absolu</h3>
                        <p class="text-sm text-gray-500 font-medium">Vous n'avez aucune notification pour le moment.</p>
                        <a href="{{ route('services.index') }}" class="inline-block mt-8 px-8 py-3 bg-[#D4AF37] text-black text-[10px] font-black uppercase tracking-widest rounded-xl hover:scale-105 transition-transform duration-300">Réserver un soin</a>
                    </div>
                @endforelse

                {{-- Pagination --}}
                <div class="mt-12">
                    {{ $notifications->links() }}
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        async function markAsRead(id) {
            try {
                const response = await fetch(`/notifications/${id}/mark-as-read`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                });
                
                if (response.ok) {
                    const el = document.getElementById(`notification-${id}`);
                    el.classList.add('opacity-60');
                    // Optionnel : masquer le bouton "Marquer comme lu"
                    el.querySelector('button[onclick*="markAsRead"]').remove();
                    // Rafraîchir le badge dans la nav si nécessaire (via Rechargement ou AJAX)
                }
            } catch (error) {
                console.error('Erreur lors du marquage comme lu:', error);
            }
        }

        async function markAllAsRead() {
            try {
                const response = await fetch('/notifications/mark-all-as-read', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                });
                
                if (response.ok) {
                    window.location.reload();
                }
            } catch (error) {
                console.error('Erreur lors du marquage de tout comme lu:', error);
            }
        }

        async function deleteNotification(id) {
            if (!confirm('Souhaitez-vous supprimer cette notification ?')) return;
            
            try {
                const response = await fetch(`/notifications/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                });
                
                if (response.ok) {
                    const el = document.getElementById(`notification-${id}`);
                    el.classList.add('scale-95', 'opacity-0');
                    setTimeout(() => el.remove(), 500);
                }
            } catch (error) {
                console.error('Erreur lors de la suppression:', error);
            }
        }
    </script>
    @endpush
</x-app-layout>
