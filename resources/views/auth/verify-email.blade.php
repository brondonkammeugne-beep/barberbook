<x-guest-layout>
    <div class="mb-10 text-center">
        <h2 class="text-xs font-black uppercase tracking-[0.4em] text-[#D4AF37] mb-3">Vérification</h2>
        <h1 class="text-4xl text-[#1A1A1A] Outfit font-black uppercase tracking-tighter">IDENTITÉ</h1>
        <p class="mt-4 text-[10px] font-black text-gray-400 uppercase tracking-widest italic leading-relaxed">
            Merci de nous avoir rejoint ! Avant de commencer, pourriez-vous vérifier votre adresse email en cliquant sur le lien que nous venons de vous envoyer ?
        </p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-8 p-4 rounded-2xl bg-emerald-50 border border-emerald-100 text-emerald-600 text-[10px] font-black uppercase tracking-widest text-center">
            {{ __('Un nouveau lien de vérification a été envoyé.') }}
        </div>
    @endif

    <div class="mt-8 flex flex-col gap-6">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <div>
                <button type="submit" class="btn-premium w-full py-5 text-[11px] tracking-[0.3em] shadow-[0_15px_40px_rgba(212,175,55,0.3)]">
                    {{ __('RENVOYER L\'EMAIL') }}
                </button>
            </div>
        </form>

        <form method="POST" action="{{ route('logout') }}" class="text-center">
            @csrf
            <button type="submit" class="text-[9px] font-black text-gray-400 uppercase tracking-widest hover:text-[#1A1A1A] transition underline decoration-[#D4AF37]/30 decoration-2">
                {{ __('Se déconnecter') }}
            </button>
        </form>
    </div>
</x-guest-layout>
