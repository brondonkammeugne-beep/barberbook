<x-app-layout>
    <div class="min-h-screen bg-[#FAF9F6] pb-24 sm:pb-12 text-[#1A1A1A]">
        
        {{-- Header Premium Light --}}
        <div class="pt-16 pb-12 px-6 bg-white border-b border-[#D4AF37]/10">
            <div class="max-w-7xl mx-auto">
                <div class="flex flex-col md:flex-row justify-between items-start md:items-end gap-10">
                    <div>
                        <h2 class="text-[10px] font-black uppercase tracking-[0.5em] text-[#D4AF37] mb-3">Réglages du Compte</h2>
                        <h1 class="text-4xl md:text-7xl text-[#1A1A1A] Outfit tracking-tighter uppercase font-black">VOTRE PROFIL</h1>
                    </div>
                </div>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-6 py-16 space-y-12">
            
            {{-- Profil Information Light --}}
            <div class="glass-card p-10 md:p-14 bg-white border-white relative overflow-hidden group hover:border-[#D4AF37]/20 transition-all duration-700 shadow-xl">
                <div class="absolute -top-24 -right-24 w-80 h-80 bg-[#D4AF37]/5 rounded-full blur-[120px] group-hover:bg-[#D4AF37]/10 transition-all"></div>
                <div class="max-w-2xl relative z-10">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            {{-- Password Change Light --}}
            <div class="glass-card p-10 md:p-14 bg-white border-white relative overflow-hidden group hover:border-[#D4AF37]/20 transition-all duration-700 shadow-xl">
                <div class="absolute -bottom-24 -left-24 w-80 h-80 bg-[#D4AF37]/5 rounded-full blur-[120px] group-hover:bg-[#D4AF37]/10 transition-all"></div>
                <div class="max-w-2xl relative z-10">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            {{-- Danger Zone Light --}}
            <div class="glass-card p-10 md:p-14 border-red-500/10 bg-red-50/20 hover:border-red-500/30 transition-all duration-700 relative overflow-hidden shadow-sm">
                <div class="max-w-2xl relative z-10">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
