<x-app-layout>
    <div class="min-h-screen bg-[#FAF9F6] pb-24 text-[#1A1A1A]">
        
        <div class="relative pt-16 pb-12 px-6 bg-white border-b border-[#D4AF37]/10">
            <div class="max-w-4xl mx-auto">
                <h2 class="text-[10px] font-black uppercase tracking-[0.5em] text-[#D4AF37] mb-2">Recrutement</h2>
                <h1 class="text-4xl md:text-6xl text-[#1A1A1A] Outfit tracking-tighter uppercase font-black">AJOUTER UN <span class="text-[#D4AF37]">COIFFEUR</span></h1>
            </div>
        </div>

        <div class="max-w-4xl mx-auto px-6 py-16">
            <div class="bg-white shadow-2xl rounded-[2.5rem] overflow-hidden border border-[#D4AF37]/10">
                <form action="{{ route('coiffeurs.store') }}" method="POST" enctype="multipart/form-data" class="p-10 space-y-10">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                        {{-- Nom --}}
                        <div>
                            <label class="block text-[10px] font-black text-[#D4AF37] uppercase tracking-[0.3em] mb-3">Nom de l'artiste</label>
                            <input type="text" name="name" required class="w-full bg-[#FAF9F6] border-2 border-[#D4AF37]/10 rounded-2xl px-8 py-5 text-[#1A1A1A] font-black focus:border-[#D4AF37] focus:ring-0 transition-all">
                        </div>

                        {{-- Spécialité --}}
                        <div>
                            <label class="block text-[10px] font-black text-[#D4AF37] uppercase tracking-[0.3em] mb-3">Spécialité (Ex: Visagiste)</label>
                            <input type="text" name="specialty" class="w-full bg-[#FAF9F6] border-2 border-[#D4AF37]/10 rounded-2xl px-8 py-5 text-[#1A1A1A] font-black focus:border-[#D4AF37] focus:ring-0 transition-all">
                        </div>
                    </div>

                    {{-- Photo --}}
                    <div>
                        <label class="block text-[10px] font-black text-[#D4AF37] uppercase tracking-[0.3em] mb-3">Portrait Professionnel</label>
                        <div class="relative group">
                            <input type="file" name="photo" id="photo" class="hidden" accept="image/*">
                            <label for="photo" class="cursor-pointer flex flex-col items-center justify-center w-full bg-[#FAF9F6] border-2 border-dashed border-[#D4AF37]/20 rounded-3xl p-12 hover:border-[#D4AF37] transition-all">
                                <span class="text-[10px] font-black uppercase text-gray-400 tracking-widest text-center">Cliquez pour uploader le portrait</span>
                            </label>
                        </div>
                    </div>

                    <button type="submit" class="w-full bg-[#1A1A1A] text-[#D4AF37] py-6 rounded-2xl text-[10px] font-black uppercase tracking-[0.3em] shadow-xl hover:bg-black transition-all">
                        INTÉGRER À L'ÉQUIPE
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>