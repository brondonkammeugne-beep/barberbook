<x-guest-layout>
    <div class="mb-12 text-center reveal">
        <h2 class="text-[10px] font-black uppercase tracking-[0.5em] text-blue-400 mb-3">Nouvelle Adhésion</h2>
        <h1 class="text-4xl md:text-5xl text-white Outfit font-black uppercase tracking-tighter">REJOINDRE</h1>
        <p class="mt-4 text-[9px] font-medium text-gray-500 uppercase tracking-[0.2em] italic">Intégrez l'élite du grooming au Cameroun</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-7">
        @csrf

        <div class="reveal">
            <x-input-label for="name" :value="__('Nom Complet')" />
            <x-text-input id="name" 
                         type="text" 
                         name="name" 
                         :value="old('name')" 
                         required 
                         autofocus 
                         autocomplete="name" 
                         placeholder="Votre Nom" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div class="reveal">
            <x-input-label for="email" :value="__('Adresse Email')" />
            <x-text-input id="email" 
                         type="email" 
                         name="email" 
                         :value="old('email')" 
                         required 
                         autocomplete="username" 
                         placeholder="votre@email.com" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="reveal">
            <x-input-label for="password" :value="__('Mot de Passe')" />
            <x-text-input id="password" 
                         type="password" 
                         name="password" 
                         required 
                         autocomplete="new-password" 
                         placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="reveal">
            <x-input-label for="password_confirmation" :value="__('Confirmation')" />
            <x-text-input id="password_confirmation" 
                         type="password" 
                         name="password_confirmation" 
                         required 
                         autocomplete="new-password" 
                         placeholder="••••••••" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="pt-4 reveal">
            <x-primary-button>
                {{ __('CRÉER MON COMPTE') }}
            </x-primary-button>
        </div>

        <div class="mt-10 text-center reveal">
            <p class="text-[10px] font-bold text-gray-500 uppercase tracking-widest">
                Déjà membre ? 
                <a href="{{ route('login') }}" class="text-blue-400 hover:text-blue-300 ml-2 transition-colors duration-300 border-b border-blue-400/30 pb-1">
                    Connectez-vous
                </a>
            </p>
        </div>
    </form>
</x-guest-layout>