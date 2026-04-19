<section>
    <header>
        <h2 class="text-3xl font-black text-[#1A1A1A] Outfit uppercase tracking-tight">
            {{ __('Informations du profil') }}
        </h2>

        <p class="mt-2 text-[10px] font-black text-gray-400 uppercase tracking-widest italic">
            {{ __("Mettez à jour les informations de votre compte et votre photo de profil.") }}
        </p>
    </header>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6" enctype="multipart/form-data">
        @csrf
        @method('patch')

        <div>
            <x-input-label for="avatar" :value="__('Photo de profil')" />
            
            @if($user->avatar)
                <div class="mb-4 mt-2">
                    <img src="{{ asset('storage/' . $user->avatar) }}" alt="Avatar" class="h-20 w-20 rounded-full object-cover border-2 border-[#D4AF37] shadow-sm">
                </div>
            @endif

            <input id="avatar" name="avatar" type="file" 
                class="mt-2 block w-full text-[10px] text-gray-500 font-bold uppercase tracking-widest file:mr-4 file:py-3 file:px-6 file:rounded-xl file:border-0 file:text-[10px] file:font-black file:bg-[#D4AF37] file:text-white hover:file:bg-[#C5A02E] transition-all cursor-pointer" />
            
            <x-input-error class="mt-2" :messages="$errors->get('avatar')" />
        </div>

        <div>
            <x-input-label for="name" :value="__('Nom')" />
            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full border-[#D4AF37] focus:border-[#D4AF37] focus:ring-[#D4AF37]" :value="old('name', $user->name)" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full border-[#D4AF37] focus:border-[#D4AF37] focus:ring-[#D4AF37]" :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div>
                    <p class="text-[10px] mt-2 text-gray-600">
                        {{ __('Votre adresse email n\'est pas vérifiée.') }}
                        <button form="send-verification" class="underline text-[10px] text-[#D4AF37] hover:text-[#C5A02E] rounded-md focus:outline-none">
                            {{ __('Cliquez ici pour renvoyer l\'email de vérification.') }}
                        </button>
                    </p>
                </div>
            @endif
        </div>

        <div class="flex items-center gap-6 pt-4">
            <button type="submit" class="bg-[#D4AF37] text-white py-4 px-10 text-[10px] font-black uppercase tracking-widest rounded-xl hover:bg-[#C5A02E] transition-all">
                {{ __('Sauvegarder') }}
            </button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-[10px] font-black text-[#D4AF37] uppercase tracking-widest"
                >{{ __('Modifications enregistrées.') }}</p>
            @endif
        </div>
    </form>
</section>