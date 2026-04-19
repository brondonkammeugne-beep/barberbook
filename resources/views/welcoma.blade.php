<x-guest-layout>
    {{-- Google Font Import pour Outfit --}}
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Outfit:wght@100;400;700;900&display=swap');
        .Outfit { font-family: 'Outfit', sans-serif; }
        
        /* Animations CSS de base */
        .reveal { opacity: 0; transform: translateY(30px); transition: all 0.8s ease-out; }
        .reveal.active { opacity: 1; transform: translateY(0); }
        .slide-up { animation: slideUp 0.8s ease-out forwards; }
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes floating {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }
        .animate-float { animation: floating 3s ease-in-out infinite; }
    </style>

    {{-- Hero Section Elite Dark --}}
    <section class="relative min-h-[90vh] flex items-center pt-24 pb-20 overflow-hidden bg-[#0f172a]">
        {{-- Dark Professional Background --}}
        <div class="absolute inset-0 z-0">
            <div class="absolute top-0 right-0 w-[1200px] h-[1200px] bg-gradient-to-br from-blue-600/10 via-purple-600/5 to-indigo-600/10 rounded-full blur-[180px] -translate-y-1/3 translate-x-1/3"></div>
            <div class="absolute bottom-0 left-0 w-[900px] h-[900px] bg-gradient-to-tr from-indigo-600/10 via-blue-600/5 to-purple-600/10 rounded-full blur-[140px] translate-y-1/3 -translate-x-1/3"></div>
            <div class="absolute inset-0 bg-gradient-to-b from-[#0f172a] via-[#020617]/50 to-[#020617]"></div>
            {{-- Correction du SVG (Guillemets simples) --}}
            <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%233b82f6\' fill-opacity=\'0.03\'%3E%3Ccircle cx=\'7\' cy=\'7\' r=\'1\'/%3E%3Ccircle cx=\'53\' cy=\'7\' r=\'1\'/%3E%3Ccircle cx=\'30\' cy=\'30\' r=\'1\'/%3E%3Ccircle cx=\'7\' cy=\'53\' r=\'1\'/%3E%3Ccircle cx=\'53\' cy=\'53\' r=\'1\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')] opacity-50"></div>
        </div>

        <div class="max-w-7xl mx-auto px-6 lg:px-12 relative z-10 w-full">
            <div class="flex flex-col lg:flex-row items-center justify-between gap-16 lg:gap-24">
                <div class="w-full lg:w-3/5 text-center lg:text-left">
                    <div class="inline-flex items-center gap-3 px-6 py-3 bg-gray-900/80 backdrop-blur-md border border-gray-700/50 rounded-2xl mb-10 slide-up shadow-lg shadow-blue-900/30">
                        <span class="w-2 h-2 rounded-full bg-gradient-to-r from-blue-500 to-purple-500 animate-pulse"></span>
                        <span class="text-[11px] font-bold text-blue-400 uppercase tracking-[0.3em]">Excellence Professionnelle</span>
                    </div>
                    
                    <h1 class="text-6xl md:text-8xl lg:text-[110px] font-black text-white leading-[0.85] tracking-tighter mb-10 slide-up Outfit">
                        L'EXPERTISE<br/>
                        <span class="bg-gradient-to-r from-blue-400 via-purple-400 to-indigo-400 bg-clip-text text-transparent uppercase">Barbier</span>
                    </h1>
                    
                    <p class="text-lg md:text-xl text-gray-300 font-medium max-w-xl mb-14 slide-up leading-relaxed mx-auto lg:mx-0">
                        Entrez dans un sanctuaire dédié à l'excellence masculine. Là où le style rencontre la maîtrise absolue.
                    </p>

                    <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start slide-up">
                        <a href="{{ route('register') }}" class="px-8 py-4 bg-gradient-to-r from-blue-500 via-purple-500 to-indigo-500 text-white font-semibold rounded-2xl hover:from-blue-600 hover:via-purple-600 hover:to-indigo-600 transition-all duration-300 shadow-xl hover:shadow-2xl transform hover:-translate-y-1 hover:scale-105">
                            RÉSERVER MA PLACE
                        </a>
                        <a href="#services" class="px-8 py-4 border-2 border-gray-600 text-gray-300 font-semibold rounded-2xl hover:bg-gray-700 hover:text-white hover:border-gray-600 transition-all duration-300 shadow-md hover:shadow-lg transform hover:-translate-y-0.5">
                            NOS SERVICES
                        </a>
                    </div>
                    
                    <div class="mt-20 flex gap-12 justify-center lg:justify-start slide-up">
                        <div class="flex flex-col bg-gray-900/70 backdrop-blur-md px-6 py-4 rounded-2xl border border-gray-700/50 shadow-lg shadow-blue-900/20">
                            <span class="text-3xl font-black text-white Outfit">4.9/5</span>
                            <span class="text-[10px] font-semibold text-gray-400 uppercase tracking-[0.2em] mt-1">Satisfaction</span>
                        </div>
                        <div class="flex flex-col bg-gray-900/70 backdrop-blur-md px-6 py-4 rounded-2xl border border-gray-700/50 shadow-lg shadow-blue-900/20">
                            <span class="text-3xl font-black text-white Outfit">15+</span>
                            <span class="text-[10px] font-semibold text-gray-400 uppercase tracking-[0.2em] mt-1">Experts</span>
                        </div>
                        <div class="flex flex-col bg-gray-900/70 backdrop-blur-md px-6 py-4 rounded-2xl border border-gray-700/50 shadow-lg shadow-blue-900/20">
                            <span class="text-3xl font-black text-white Outfit">10ans</span>
                            <span class="text-[10px] font-semibold text-gray-400 uppercase tracking-[0.2em] mt-1">Expérience</span>
                        </div>
                    </div>
                </div>

                <div class="w-full lg:w-2/5 relative animate-float delay-700 hidden lg:block">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#0f172a]/20 via-transparent to-transparent z-10"></div>
                    <img src="https://images.unsplash.com/photo-1503951914875-452162b0f3f1?q=80&w=2070&auto=format&fit=crop" 
                         alt="Premium Barber" 
                         class="rounded-3xl border border-gray-700/30 shadow-2xl hover:shadow-3xl transition-all duration-1000 transform hover:scale-105 object-cover h-[500px] w-full">
                    <div class="absolute -bottom-10 -left-10 bg-gradient-to-br from-blue-600 via-purple-600 to-indigo-600 text-white p-8 rounded-3xl shadow-2xl backdrop-blur-sm">
                        <p class="text-[10px] font-semibold text-white/90 uppercase tracking-[0.3em] mb-3">Service Premium</p>
                        <p class="text-xl font-black tracking-tight Outfit">COUPE SIGNATURE</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Section Services Midnight --}}
    <section id="services" class="py-32 bg-[#020617]">
        <div class="max-w-7xl mx-auto px-6 lg:px-12">
            <div class="flex flex-col md:flex-row justify-between items-end mb-24 gap-10 reveal">
                <div class="max-w-2xl border-l-[3px] border-l-blue-500 pl-8">
                    <h2 class="text-[10px] font-black uppercase tracking-[0.5em] text-blue-400 mb-4">Notre Carte</h2>
                    <h1 class="text-4xl md:text-7xl text-white Outfit tracking-tighter uppercase font-black">SERVICES<br/>SIGNATURE</h1>
                </div>
                <a href="{{ route('services.index') }}" class="text-[10px] font-black uppercase tracking-widest text-blue-400 hover:border-b border-blue-400 transition-all pb-1">Explorer la carte</a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-12">
                {{-- Service 1 --}}
                <div class="reveal p-10 bg-gray-900/60 backdrop-blur-md border border-gray-700/50 overflow-hidden relative group rounded-2xl">
                    <div class="absolute -top-16 -right-16 w-56 h-56 bg-blue-500/5 rounded-full group-hover:bg-blue-500/10 transition-all duration-700"></div>
                    <div class="relative z-10">
                        <span class="text-5xl block mb-10 opacity-80">✂️</span>
                        <h3 class="text-2xl font-black text-white Outfit uppercase tracking-tight mb-4 group-hover:text-blue-400 transition-colors">Coupe Royale</h3>
                        <p class="text-xs text-gray-400 font-medium mb-12 leading-relaxed italic uppercase tracking-widest">Maîtrise absolue du cheveu & visagisme avancé.</p>
                        <div class="flex justify-between items-end">
                            <div class="flex flex-col">
                                <span class="text-[8px] font-black text-gray-500 uppercase tracking-widest">Temps</span>
                                <span class="text-xs font-black text-white uppercase tracking-widest mt-1 italic">45 MINUTES</span>
                            </div>
                            <span class="text-4xl font-black text-blue-400 Outfit tracking-tighter">5 000 <small class="text-[10px]">CFA</small></span>
                        </div>
                    </div>
                </div>

                {{-- Service 2 --}}
                <div class="reveal p-10 bg-gray-900/60 backdrop-blur-md border border-gray-700/50 overflow-hidden relative group rounded-2xl" style="transition-delay: 100ms;">
                    <div class="absolute -top-16 -right-16 w-56 h-56 bg-blue-500/5 rounded-full group-hover:bg-blue-500/10 transition-all duration-700"></div>
                    <div class="relative z-10">
                        <span class="text-5xl block mb-10 opacity-80">🪒</span>
                        <h3 class="text-2xl font-black text-white Outfit uppercase tracking-tight mb-4 group-hover:text-blue-400 transition-colors">Barbe Héritage</h3>
                        <p class="text-xs text-gray-400 font-medium mb-12 leading-relaxed italic uppercase tracking-widest">Rituel à l'ancienne, serviette chaude & contours laser.</p>
                        <div class="flex justify-between items-end">
                            <div class="flex flex-col">
                                <span class="text-[8px] font-black text-gray-500 uppercase tracking-widest">Temps</span>
                                <span class="text-xs font-black text-white uppercase tracking-widest mt-1 italic">30 MINUTES</span>
                            </div>
                            <span class="text-4xl font-black text-blue-400 Outfit tracking-tighter">3 000 <small class="text-[10px]">CFA</small></span>
                        </div>
                    </div>
                </div>

                {{-- Service 3 --}}
                <div class="reveal p-10 bg-gray-900/80 backdrop-blur-md border border-blue-500/30 overflow-hidden relative group rounded-2xl" style="transition-delay: 200ms;">
                    <div class="absolute -top-16 -right-16 w-56 h-56 bg-blue-500/10 rounded-full blur-3xl"></div>
                    <div class="relative z-10">
                        <span class="text-5xl block mb-10 opacity-80">💆‍♂️</span>
                        <h3 class="text-2xl font-black text-white Outfit uppercase tracking-tight mb-4 text-blue-400">Soin Privilège</h3>
                        <p class="text-xs text-gray-400 font-medium mb-12 leading-relaxed italic uppercase tracking-widest">Soin du visage revitalisant & massage crânien.</p>
                        <div class="flex justify-between items-end">
                            <div class="flex flex-col">
                                <span class="text-[8px] font-black text-gray-500 uppercase tracking-widest">Temps</span>
                                <span class="text-xs font-black text-blue-400 uppercase tracking-widest mt-1 italic">60 MINUTES</span>
                            </div>
                            <span class="text-4xl font-black text-blue-400 Outfit tracking-tighter">10 000 <small class="text-[10px]">CFA</small></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Final CTA Section Midnight --}}
    <section class="py-40 bg-[#020617] flex justify-center text-center px-10 relative overflow-hidden">
        <div class="absolute top-0 left-0 w-full h-[1px] bg-gradient-to-r from-transparent via-blue-500/30 to-transparent"></div>
        <div class="max-w-4xl relative z-10 reveal">
            <h1 class="text-5xl md:text-9xl font-black text-white Outfit tracking-tighter uppercase mb-14 leading-[0.85]">
                ENTREZ DANS LE<br/><span class="bg-gradient-to-r from-blue-400 to-purple-400 bg-clip-text text-transparent">CERCLE PRIVÉ</span>
            </h1>
            <p class="text-[11px] font-black text-gray-400 uppercase tracking-[0.6em] mb-16 italic">Une expérience Grooming réservée aux connaisseurs</p>
            <a href="{{ route('register') }}" class="px-16 py-6 bg-gradient-to-r from-blue-500 via-purple-500 to-indigo-500 text-white font-semibold rounded-2xl hover:from-blue-600 hover:via-purple-600 hover:to-indigo-600 transition-all duration-300 shadow-xl hover:shadow-2xl transform hover:-translate-y-1 hover:scale-105 text-lg Outfit">RÉSERVER MON SIÈGE</a>
        </div>
        {{-- Decorative Elements --}}
        <div class="absolute top-1/2 left-10 -translate-y-1/2 opacity-10 pointer-events-none hidden xl:block">
            <span class="text-[200px] font-black text-gray-400/20 Outfit">BK</span>
        </div>
    </section>

    {{-- Script pour déclencher les animations au scroll --}}
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const observerOptions = { threshold: 0.1 };
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('active');
                    }
                });
            }, observerOptions);

            document.querySelectorAll('.reveal').forEach(el => observer.observe(el));
        });
    </script>
</x-guest-layout>