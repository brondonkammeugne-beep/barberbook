<x-guest-layout>
    <div class="mb-12 text-center reveal">
        <h2 class="text-[10px] font-black uppercase tracking-[0.5em] text-blue-400 mb-3">Accès Privé</h2>
        <h1 class="text-4xl md:text-5xl text-white Outfit font-black uppercase tracking-tighter">RECONNEXION</h1>
        <p class="mt-4 text-[9px] font-medium text-gray-500 uppercase tracking-[0.2em] italic">Entrez dans le sanctuaire BarberBook</p>
    </div>

    <x-auth-session-status class="mb-6" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-8">
        @csrf

        <div class="reveal">
            <x-input-label for="email" :value="__('Identifiant (Email)')" />
            <x-text-input id="email" 
                         type="email" 
                         name="email" 
                         :value="old('email')" 
                         required 
                         autofocus 
                         autocomplete="username" 
                         placeholder="gentleman@barber.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="reveal">
            <div class="flex justify-between items-center mb-2">
                <x-input-label for="password" :value="__('Mot de Passe')" />
                @if (Route::has('password.request'))
                    <a class="text-[9px] font-bold text-gray-500 hover:text-blue-400 uppercase tracking-widest transition-colors duration-300" href="{{ route('password.request') }}">
                        {{ __('Oublié ?') }}
                    </a>
                @endif
            </div>
            <x-text-input id="password" 
                         type="password"
                         name="password"
                         required 
                         autocomplete="current-password" 
                         placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="block reveal">
            <label for="remember_me" class="inline-flex items-center cursor-pointer group">
                <input id="remember_me" type="checkbox" class="w-4 h-4 rounded border-white/10 bg-gray-900/50 text-blue-600 shadow-sm focus:ring-0 focus:ring-offset-0 transition-all cursor-pointer" name="remember">
                <span class="ms-3 text-[10px] font-bold text-gray-500 uppercase tracking-widest group-hover:text-gray-300 transition-colors duration-300">{{ __('Rester connecté') }}</span>
            </label>
        </div>

        <div class="pt-2 reveal">
            <x-primary-button>
                {{ __('SE CONNECTER') }}
            </x-primary-button>
        </div>

        <div class="mt-12 text-center reveal">
            <p class="text-[10px] font-bold text-gray-500 uppercase tracking-widest">
                Pas encore membre ? 
                <a href="{{ route('register') }}" class="text-blue-400 hover:text-blue-300 ml-2 transition-colors duration-300 border-b border-blue-400/30 pb-1">
                    Rejoindre le Cercle
                </a>
            </p>
        </div>
    </form>
</x-guest-layout>