<nav x-data="{ open: false }" class="bg-[#020617]/80 backdrop-blur-xl border-b border-white/5 sticky top-0 z-50 shadow-[0_10px_30px_-15px_rgba(0,0,0,0.5)]">
    <div class="max-w-7xl mx-auto px-6 sm:px-10 lg:px-12">
        <div class="flex justify-between h-20"> {{-- Hauteur réduite pour un look plus moderne --}}
            <div class="flex items-center">
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="group flex items-center gap-3">
                        <div class="w-10 h-10 bg-gradient-to-br from-[#D4AF37] to-[#B8860B] rounded-xl flex items-center justify-center shadow-[0_0_20px_-5px_rgba(212,175,55,0.4)] group-hover:scale-110 group-hover:rotate-3 transition-all duration-500">
                            <span class="text-black font-black text-xl">L</span>
                        </div>
                        <span class="text-lg font-black text-white Outfit uppercase tracking-[0.2em]">L'Obsi<span class="text-[#D4AF37] group-hover:text-white transition-colors">dienne</span></span>
                    </a>
                </div>

                <div class="hidden space-x-10 sm:-my-px sm:ml-16 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="text-[11px] font-bold uppercase tracking-widest transition-all duration-300">
                        Tableau de bord
                    </x-nav-link>
                    <x-nav-link :href="route('services.index')" :active="request()->routeIs('services.*')" class="text-[11px] font-bold uppercase tracking-widest transition-all duration-300">
                        Nos Services
                    </x-nav-link>
                    @auth
                        @if(!Auth::user()->is_admin)
                            <x-nav-link :href="route('appointments.index')" :active="request()->routeIs('appointments.*')" class="text-[11px] font-bold uppercase tracking-widest transition-all duration-300">
                                Mes Séances
                            </x-nav-link>
                        @else
                            <x-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')" class="text-[11px] font-bold uppercase tracking-widest transition-all duration-300 text-[#D4AF37]">
                                Admin
                            </x-nav-link>
                        @endif
                    @endauth
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ml-6">
                @if(Auth::user()->is_admin)
                    <div class="mr-6 px-4 py-1 bg-[#D4AF37]/10 border border-[#D4AF37]/20 rounded-full flex items-center gap-2">
                        <span class="relative flex h-2 w-2">
                          <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-[#D4AF37] opacity-75"></span>
                          <span class="relative inline-flex rounded-full h-2 w-2 bg-[#D4AF37]"></span>
                        </span>
                        <span class="text-[10px] font-black text-[#D4AF37] uppercase tracking-[0.2em]">Admin Elite</span>
                    </div>
                @endif

                {{-- Notification Bell --}}
                <div class="mr-4 relative" x-data="{ openNotifications: false }">
                    <button @click="openNotifications = !openNotifications" class="p-2.5 rounded-xl bg-white/5 border border-white/5 text-gray-400 hover:text-[#D4AF37] hover:bg-white/10 hover:border-[#D4AF37]/30 transition-all duration-300 relative group">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                        
                        @php
                            $unreadCount = 0;
                            if (Illuminate\Support\Facades\Schema::hasTable('notifications')) {
                                $unreadCount = Auth::user()->unreadNotifications->count();
                            }
                        @endphp
                        
                        @if($unreadCount > 0)
                            <span class="absolute top-0 right-0 -mr-1 -mt-1 w-5 h-5 bg-[#D4AF37] text-black text-[10px] font-black rounded-full flex items-center justify-center shadow-[0_0_15px_rgba(212,175,55,0.5)] border-2 border-[#020617]">
                                {{ $unreadCount > 9 ? '9+' : $unreadCount }}
                            </span>
                        @endif
                    </button>

                    <div x-show="openNotifications" 
                         @click.away="openNotifications = false"
                         x-transition:enter="transition ease-out duration-200"
                         x-transition:enter-start="opacity-0 scale-95"
                         x-transition:enter-end="opacity-100 scale-100"
                         x-transition:leave="transition ease-in duration-75"
                         x-transition:leave-start="opacity-100 scale-100"
                         x-transition:leave-end="opacity-0 scale-95"
                         class="absolute right-0 mt-3 w-80 bg-[#0f172a] border border-white/10 rounded-2xl shadow-[0_20px_50px_rgba(0,0,0,0.5)] overflow-hidden z-[60]"
                         style="display: none;">
                        
                        <div class="px-5 py-4 border-b border-white/5 flex items-center justify-between bg-white/[0.02]">
                            <span class="text-[10px] font-black uppercase tracking-[0.2em] text-[#D4AF37]">Notifications</span>
                            <a href="{{ route('notifications.index') }}" class="text-[9px] font-black uppercase tracking-widest text-gray-500 hover:text-white transition">Voir tout</a>
                        </div>

                        <div class="max-h-96 overflow-y-auto divide-y divide-white/5">
                            @if(Illuminate\Support\Facades\Schema::hasTable('notifications'))
                                @forelse(Auth::user()->unreadNotifications->take(5) as $notification)
                                    <div class="px-5 py-4 hover:bg-white/[0.03] transition group cursor-pointer" onclick="window.location='{{ route('notifications.index') }}'">
                                        <div class="flex gap-4">
                                            <div class="shrink-0 w-8 h-8 rounded-lg flex items-center justify-center 
                                                @if(($notification->data['type'] ?? '') === 'warning') bg-red-500/10 text-red-500 @else bg-[#D4AF37]/10 text-[#D4AF37] @endif">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                            </div>
                                            <div>
                                                <p class="text-[11px] font-black text-white leading-tight mb-1">{{ $notification->data['title'] ?? 'Notification' }}</p>
                                                <p class="text-[10px] text-gray-500 font-medium line-clamp-2 leading-relaxed">{{ $notification->data['message'] ?? '' }}</p>
                                                <p class="text-[9px] text-gray-600 font-bold uppercase tracking-tighter mt-2">{{ $notification->created_at->diffForHumans() }}</p>
                                            </div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="px-5 py-10 text-center">
                                        <p class="text-[10px] font-black uppercase tracking-widest text-gray-600">Aucune nouvelle notification</p>
                                    </div>
                                @endforelse
                            @else
                                <div class="px-5 py-10 text-center">
                                    <p class="text-[10px] font-black uppercase tracking-widest text-gray-600 italic">Initialisation du système...</p>
                                </div>
                            @endif
                        </div>

                        @if($unreadCount > 0)
                            <div class="p-3 bg-white/[0.02] border-t border-white/5">
                                <button onclick="markAllAsRead()" class="w-full py-2.5 rounded-xl bg-white/5 text-[9px] font-black uppercase tracking-widest text-gray-400 hover:text-white hover:bg-[#D4AF37]/20 transition-all duration-300">
                                    Tout marquer comme lu
                                </button>
                            </div>
                        @endif
                    </div>
                </div>

                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-5 py-2.5 border border-white/5 text-[10px] font-black uppercase tracking-widest rounded-xl text-gray-400 bg-white/5 hover:text-white hover:bg-white/10 hover:border-[#D4AF37]/30 transition-all duration-300 group">
                            <div class="flex items-center gap-2">
                                <div class="w-2 h-2 rounded-full bg-[#D4AF37] shadow-[0_0_10px_rgba(212,175,55,0.5)]"></div>
                                {{ Auth::user()->name }}
                            </div>
                            <div class="ml-3 group-hover:translate-y-0.5 transition-transform">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <div class="bg-[#0f172a] border border-white/10 rounded-xl overflow-hidden shadow-2xl p-1">
                            <x-dropdown-link :href="route('profile.edit')" class="rounded-lg text-[11px] font-bold uppercase tracking-wider text-gray-400 hover:text-white hover:bg-[#D4AF37]/20">
                                Profil Privé
                            </x-dropdown-link>

                            @if(Auth::user()->is_admin)
                                <x-dropdown-link href="/admin" class="rounded-lg text-[11px] font-bold uppercase tracking-wider text-[#D4AF37] hover:bg-[#D4AF37]/20">
                                    Expert Vision
                                </x-dropdown-link>
                            @endif

                            <div class="h-[1px] bg-white/5 my-1 mx-2"></div>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();" class="rounded-lg text-[11px] font-bold uppercase tracking-wider text-red-400 hover:bg-red-500/10">
                                    Déconnexion
                                </x-dropdown-link>
                            </form>
                        </div>
                    </x-slot>
                </x-dropdown>
            </div>

            <div class="-mr-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-3 rounded-xl text-gray-400 hover:text-white hover:bg-white/5 transition-all">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-[#0B0E14] border-t border-white/5 animate-fade-in-down">
        <div class="pt-4 pb-4 space-y-2 px-6">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="rounded-xl text-gray-400">
                Tableau de bord
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('services.index')" :active="request()->routeIs('services.*')" class="rounded-xl text-gray-400">
                Nos Services
            </x-responsive-nav-link>
            @auth
                @if(!Auth::user()->is_admin)
                    <x-responsive-nav-link :href="route('appointments.index')" :active="request()->routeIs('appointments.*')" class="rounded-xl text-gray-400">
                        Mes Séances
                    </x-responsive-nav-link>
                @endif
            @endauth
        </div>

        <div class="pt-6 pb-6 border-t border-white/5">
            <div class="px-8 flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-[#D4AF37] to-[#B8860B] flex items-center justify-center text-black font-black shadow-lg">
                    {{ substr(Auth::user()->name, 0, 1) }}
                </div>
                <div>
                    <div class="text-sm font-black text-white uppercase tracking-wider">{{ Auth::user()->name }}</div>
                    <div class="text-[10px] text-gray-500 uppercase tracking-widest font-medium">{{ Auth::user()->email }}</div>
                </div>
            </div>

            <div class="mt-6 space-y-2 px-4">
                <x-responsive-nav-link :href="route('profile.edit')" class="rounded-xl text-gray-400">
                    Profil Privé
                </x-responsive-nav-link>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();" class="rounded-xl text-red-400 bg-red-500/5">
                        Déconnexion
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>