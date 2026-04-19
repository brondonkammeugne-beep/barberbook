<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h2 class="text-3xl font-black text-white tracking-tight Outfit uppercase">Gestion des <span class="text-[#D4AF37]">Clients</span></h2>
                <p class="text-sm text-gray-400 mt-0.5 font-bold tracking-widest uppercase">Consultez et gérez les utilisateurs inscrits sur la plateforme</p>
            </div>
            <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-2 bg-[#D4AF37]/10 text-[#D4AF37] px-5 py-2.5 rounded-xl font-bold text-[10px] uppercase tracking-widest hover:bg-[#D4AF37]/20 transition-all border border-[#D4AF37]/20">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                Retour
            </a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            {{-- Message de succès / erreur --}}
            @if(session('success'))
                <div class="flex items-center gap-3 bg-emerald-50 border border-emerald-200 text-emerald-800 px-5 py-4 rounded-2xl shadow-sm">
                    <svg class="w-5 h-5 text-emerald-500 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span class="font-semibold text-sm">{{ session('success') }}</span>
                </div>
            @endif
            @if($errors->any())
                <div class="flex items-center gap-3 bg-red-50 border border-red-200 text-red-800 px-5 py-4 rounded-2xl shadow-sm">
                    <svg class="w-5 h-5 text-red-500 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                    <span class="font-semibold text-sm">{{ $errors->first() }}</span>
                </div>
            @endif

            {{-- 📋 Liste des clients --}}
            <div class="glass-card bg-[#050505] rounded-3xl shadow-2xl border border-[#D4AF37]/20 overflow-hidden">
                
                {{-- En-tête de la table & Recherche --}}
                <div class="bg-[#0B0E14] border-b border-[#D4AF37]/10 p-6 flex flex-col sm:flex-row justify-between items-center gap-4">
                    <h3 class="font-black text-[#D4AF37] uppercase tracking-widest text-sm">Tous les clients</h3>
                    <form action="{{ route('admin.users.index') }}" method="GET" class="w-full sm:w-auto flex items-center gap-2">
                        <div class="relative w-full sm:w-72">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                            </div>
                            <input type="text" name="search" placeholder="Rechercher par nom ou email..." 
                                   class="pl-10 w-full rounded-xl border-[#D4AF37]/20 focus:ring-2 focus:ring-[#D4AF37] focus:border-[#D4AF37] transition text-sm bg-black/40 text-white placeholder-gray-500"
                                   value="{{ request('search') }}">
                        </div>
                        <button type="submit" class="bg-[#D4AF37] text-black px-4 py-2.5 rounded-xl text-[10px] uppercase font-black tracking-widest hover:bg-[#B8860B] transition">
                            Filtrer
                        </button>
                        @if(request('search'))
                            <a href="{{ route('admin.users.index') }}" class="px-3 py-2.5 rounded-xl border border-[#D4AF37]/20 text-[#D4AF37] hover:bg-[#D4AF37]/10 transition" title="Effacer la recherche">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                            </a>
                        @endif
                    </form>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left whitespace-nowrap">
                        <thead>
                            <tr class="bg-[#0B0E14] text-[#D4AF37] text-[10px] uppercase tracking-widest border-b border-[#D4AF37]/20">
                                <th class="py-4 px-6 font-semibold">Client</th>
                                <th class="py-4 px-6 font-semibold">Date d'inscription</th>
                                <th class="py-4 px-6 font-semibold text-center">Rendez-vous</th>
                                <th class="py-4 px-6 font-semibold text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#D4AF37]/10 text-white">
                            @forelse($users as $user)
                                <tr class="hover:bg-[#1A1A1A] transition-colors group border-b border-[#D4AF37]/5">
                                    {{-- Client --}}
                                    <td class="py-4 px-6">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-full bg-gradient-to-br from-[#D4AF37] to-[#B8860B] text-black flex items-center justify-center text-sm font-black flex-shrink-0 shadow-lg">
                                                {{ strtoupper(substr($user->name, 0, 1)) }}
                                            </div>
                                            <div>
                                                <p class="font-black text-white Outfit tracking-tight text-sm flex items-center gap-2 uppercase">
                                                    {{ $user->name }}
                                                    @if($user->is_admin)
                                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[8px] font-black uppercase tracking-widest bg-[#D4AF37]/20 text-[#D4AF37] border border-[#D4AF37]/30">Admin</span>
                                                    @endif
                                                </p>
                                                <p class="text-[10px] tracking-widest font-black uppercase text-gray-500">{{ $user->email }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    
                                    {{-- Date Inscription --}}
                                    <td class="py-4 px-6">
                                        <div class="flex items-center gap-2 text-sm text-gray-600">
                                            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                            <span class="font-medium">{{ $user->created_at->format('d/m/Y') }}</span>
                                        </div>
                                    </td>

                                    {{-- Statistiques --}}
                                    <td class="py-4 px-6 text-center">
                                        <span class="inline-flex items-center justify-center min-w-[2rem] h-8 px-2 rounded-lg bg-white/5 text-gray-300 font-bold text-sm border border-white/10 group-hover:border-[#D4AF37] group-hover:text-[#D4AF37] transition">
                                            {{ $user->appointments_count }}
                                        </span>
                                    </td>

                                    {{-- Actions --}}
                                    <td class="py-4 px-6 text-right">
                                        <div class="flex justify-end items-center gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                            <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce compte client ? Ses rendez-vous seront perdus.')">
                                                @csrf @method('DELETE')
                                                <button type="submit" title="Supprimer le client" class="w-8 h-8 rounded-lg bg-red-50 text-red-500 hover:bg-red-500 hover:text-white flex items-center justify-center transition border border-red-100 hover:border-red-500">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                                </button>
                                            </form>
                                        </div>
                                        <span class="text-xs font-semibold text-gray-400 group-hover:hidden">Modifier</span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-12 px-6 text-center text-gray-500">
                                        <div class="flex flex-col items-center justify-center gap-3">
                                            <div class="w-12 h-12 bg-white/5 rounded-full flex items-center justify-center text-gray-600">
                                                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                                            </div>
                                            <p class="font-bold text-gray-500">Aucun client trouvé.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                {{-- Pagination si nécessaire --}}
                @if($users->hasPages())
                    <div class="p-6 border-t border-[#D4AF37]/10 bg-[#0B0E14]">
                        {{ $users->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
