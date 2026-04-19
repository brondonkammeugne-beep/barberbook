<x-guest-layout>
    <div class="mb-10 text-center">
        <h2 class="text-xs font-black uppercase tracking-[0.4em] text-[#D4AF37] mb-3">Sécurité</h2>
        <h1 class="text-4xl text-[#1A1A1A] Outfit font-black uppercase tracking-tighter">RÉINITIALISATION</h1>
        <p class="mt-4 text-[10px] font-black text-gray-400 uppercase tracking-widest italic">Définissez votre nouveau mot de passe secret</p>
    </div>

    <form method="POST" action="{{ route('password.store') }}" class="space-y-6">
        @csrf

        <!-- Password Reset Token -->
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-[10px] font-black text-[#D4AF37] uppercase tracking-[0.2em] mb-2">Votre Email</label>
            <input id="email" 
                   class="block w-full bg-[#FAF9F6] border-2 border-[#D4AF37]/10 rounded-2xl px-6 py-4 text-[#1A1A1A] font-medium focus:border-[#D4AF37] focus:ring-0 transition-all shadow-inner" 
                   type="email" 
                   name="email" 
                   :value="old('email', $request->email)" 
                   required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-6">
            <label for="password" class="block text-[10px] font-black text-[#D4AF37] uppercase tracking-[0.2em] mb-2">Nouveau Mot de Passe</label>
            <input id="password" 
                   class="block w-full bg-[#FAF9F6] border-2 border-[#D4AF37]/10 rounded-2xl px-6 py-4 text-[#1A1A1A] font-medium focus:border-[#D4AF37] focus:ring-0 transition-all shadow-inner" 
                   type="password" 
                   name="password" 
                   required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-6">
            <label for="password_confirmation" class="block text-[10px] font-black text-[#D4AF37] uppercase tracking-[0.2em] mb-2">Confirmation</label>
            <input id="password_confirmation" 
                   class="block w-full bg-[#FAF9F6] border-2 border-[#D4AF37]/10 rounded-2xl px-6 py-4 text-[#1A1A1A] font-medium focus:border-[#D4AF37] focus:ring-0 transition-all shadow-inner" 
                   type="password" 
                   name="password_confirmation" 
                   required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="pt-10">
            <button type="submit" class="btn-premium w-full py-5 text-[11px] tracking-[0.3em] shadow-[0_15px_40px_rgba(212,175,55,0.3)]">
                {{ __('RÉINITIALISER') }}
            </button>
        </div>
    </form>
</x-guest-layout>
