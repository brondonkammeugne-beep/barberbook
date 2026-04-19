<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>L'Obsidienne | Haute Coiffure & Excellence</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    </head>
    <body class="font-sans antialiased text-gray-100 bg-[#0B0E14] selection:bg-[#D4AF37]/30 selection:text-[#B8860B]">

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
    <section class="relative min-h-[90vh] flex items-center pt-24 pb-20 overflow-hidden bg-[#0B0E14]">
        {{-- Luxury Dark & Gold Background --}}
        <div class="absolute inset-0 z-0 pointer-events-none">
            <div class="absolute top-0 right-0 w-[1200px] h-[1200px] bg-gradient-to-br from-[#D4AF37]/10 via-[#D4AF37]/5 to-transparent rounded-full blur-[180px] -translate-y-1/3 translate-x-1/3"></div>
            <div class="absolute bottom-0 left-0 w-[900px] h-[900px] bg-gradient-to-tr from-[#D4AF37]/5 via-transparent to-transparent rounded-full blur-[140px] translate-y-1/3 -translate-x-1/3"></div>
            <div class="absolute inset-0 bg-gradient-to-b from-[#0B0E14] via-[#050505]/50 to-[#050505]"></div>
            {{-- Dot map avec couleur or (%23D4AF37) --}}
            <div class="absolute inset-0 bg-[url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%23D4AF37\' fill-opacity=\'0.05\'%3E%3Ccircle cx=\'7\' cy=\'7\' r=\'1\'/%3E%3Ccircle cx=\'53\' cy=\'7\' r=\'1\'/%3E%3Ccircle cx=\'30\' cy=\'30\' r=\'1\'/%3E%3Ccircle cx=\'7\' cy=\'53\' r=\'1\'/%3E%3Ccircle cx=\'53\' cy=\'53\' r=\'1\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E')] opacity-50"></div>
        </div>

        <div class="max-w-7xl mx-auto px-6 lg:px-12 relative z-10 w-full">
            <div class="flex flex-col lg:flex-row items-center justify-between gap-16 lg:gap-24">
                <div class="w-full lg:w-3/5 text-center lg:text-left">
                    <div class="inline-flex items-center gap-3 px-6 py-3 bg-[#151921]/80 backdrop-blur-md border border-[#D4AF37]/20 rounded-2xl mb-10 slide-up shadow-lg">
                        <span class="w-2 h-2 rounded-full bg-[#D4AF37] animate-pulse shadow-[0_0_8px_#D4AF37]"></span>
                        <span class="text-[11px] font-bold text-[#D4AF37] uppercase tracking-[0.3em]">Excellence Professionnelle</span>
                    </div>
                    
                    <h1 class="text-6xl md:text-8xl lg:text-[110px] font-black text-white leading-[0.85] tracking-tighter mb-10 slide-up Outfit">
                        L'EXPERTISE<br/>
                        <span class="gold-gradient-text uppercase">Barbier</span>
                    </h1>
                    
                    <p class="text-lg md:text-xl text-gray-300 font-medium max-w-xl mb-14 slide-up leading-relaxed mx-auto lg:mx-0">
                        Entrez dans un sanctuaire dédié à l'excellence masculine. Là où le style rencontre la maîtrise absolue.
                    </p>

                    <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start slide-up">
                        <a href="{{ route('register') }}" class="btn-premium">
                            RÉSERVER MA PLACE
                        </a>
                        <a href="#services" class="btn-outline border-2">
                            NOS SERVICES
                        </a>
                    </div>
                    
                    <div class="mt-20 flex gap-12 justify-center lg:justify-start slide-up">
                        <div class="flex flex-col bg-[#151921]/70 backdrop-blur-md px-6 py-4 rounded-2xl border border-[#D4AF37]/10 shadow-lg relative overflow-hidden group hover:border-[#D4AF37]/30 transition-all">
                            <span class="text-3xl font-black text-white Outfit group-hover:text-[#D4AF37] transition-all">4.9/5</span>
                            <span class="text-[10px] font-semibold text-gray-400 uppercase tracking-[0.2em] mt-1">Satisfaction</span>
                        </div>
                        <div class="flex flex-col bg-[#151921]/70 backdrop-blur-md px-6 py-4 rounded-2xl border border-[#D4AF37]/10 shadow-lg relative overflow-hidden group hover:border-[#D4AF37]/30 transition-all">
                            <span class="text-3xl font-black text-white Outfit group-hover:text-[#D4AF37] transition-all">15+</span>
                            <span class="text-[10px] font-semibold text-gray-400 uppercase tracking-[0.2em] mt-1">Experts</span>
                        </div>
                        <div class="flex flex-col bg-[#151921]/70 backdrop-blur-md px-6 py-4 rounded-2xl border border-[#D4AF37]/10 shadow-lg relative overflow-hidden group hover:border-[#D4AF37]/30 transition-all">
                            <span class="text-3xl font-black text-white Outfit group-hover:text-[#D4AF37] transition-all">10ans</span>
                            <span class="text-[10px] font-semibold text-gray-400 uppercase tracking-[0.2em] mt-1">Expérience</span>
                        </div>
                    </div>
                </div>

                <div class="w-full lg:w-2/5 relative animate-float delay-700 hidden lg:block">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#0B0E14]/70 via-transparent to-transparent z-10"></div>
                    <img src="https://images.unsplash.com/photo-1503951914875-452162b0f3f1?q=80&w=2070&auto=format&fit=crop" 
                         alt="Premium Barber" 
                         class="rounded-3xl border border-[#D4AF37]/30 shadow-[0_20px_50px_-15px_rgba(212,175,55,0.3)] transition-all duration-1000 transform hover:scale-105 object-cover h-[500px] w-full">
                    <div class="absolute -bottom-10 -left-10 bg-[#151921]/90 border border-[#D4AF37]/30 text-white p-8 rounded-3xl shadow-[0_20px_50px_-12px_rgba(212,175,55,0.3)] backdrop-blur-md z-20">
                        <p class="text-[10px] font-semibold text-[#D4AF37] uppercase tracking-[0.3em] mb-3">Service Premium</p>
                        <p class="text-xl font-black tracking-tight Outfit">COUPE SIGNATURE</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Section Services Midnight --}}
    <section id="services" class="py-32 bg-[#050505]">
        <div class="max-w-7xl mx-auto px-6 lg:px-12">
            <div class="flex flex-col md:flex-row justify-between items-end mb-24 gap-10 reveal">
                <div class="max-w-2xl border-l-[3px] border-l-[#D4AF37] pl-8">
                    <h2 class="text-[10px] font-black uppercase tracking-[0.5em] text-[#D4AF37] mb-4">Notre Carte</h2>
                    <h1 class="text-4xl md:text-7xl text-white Outfit tracking-tighter uppercase font-black">SERVICES<br/>SIGNATURE</h1>
                </div>
                <a href="{{ route('services.index') }}" class="text-[10px] font-black uppercase tracking-widest text-[#D4AF37] hover:bg-[#D4AF37] hover:text-black hover:px-4 py-2 rounded-lg transition-all duration-300">Explorer la carte</a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-12">
                {{-- Service 1 --}}
                <div class="reveal glass-card p-10 overflow-hidden relative group">
                    <div class="absolute -top-16 -right-16 w-56 h-56 bg-[#D4AF37]/5 rounded-full group-hover:bg-[#D4AF37]/15 transition-all duration-700 blur-2xl"></div>
                    <div class="relative z-10">
                        <span class="text-5xl block mb-10 opacity-80">✂️</span>
                        <h3 class="text-2xl font-black text-white Outfit uppercase tracking-tight mb-4 group-hover:text-[#D4AF37] transition-colors">Coupe Royale</h3>
                        <p class="text-xs text-gray-400 font-medium mb-12 leading-relaxed italic uppercase tracking-widest">Maîtrise absolue du cheveu & visagisme avancé.</p>
                        <div class="flex justify-between items-end">
                            <div class="flex flex-col">
                                <span class="text-[8px] font-black text-gray-500 uppercase tracking-widest">Temps</span>
                                <span class="text-xs font-black text-white uppercase tracking-widest mt-1 italic">45 MINUTES</span>
                            </div>
                            <span class="text-4xl font-black text-[#D4AF37] Outfit tracking-tighter">5 000 <small class="text-[10px]">CFA</small></span>
                        </div>
                    </div>
                </div>

                {{-- Service 2 --}}
                <div class="reveal glass-card p-10 overflow-hidden relative group" style="transition-delay: 100ms;">
                    <div class="absolute -top-16 -right-16 w-56 h-56 bg-[#D4AF37]/5 rounded-full group-hover:bg-[#D4AF37]/15 transition-all duration-700 blur-2xl"></div>
                    <div class="relative z-10">
                        <span class="text-5xl block mb-10 opacity-80">🪒</span>
                        <h3 class="text-2xl font-black text-white Outfit uppercase tracking-tight mb-4 group-hover:text-[#D4AF37] transition-colors">Barbe Héritage</h3>
                        <p class="text-xs text-gray-400 font-medium mb-12 leading-relaxed italic uppercase tracking-widest">Rituel à l'ancienne, serviette chaude & contours laser.</p>
                        <div class="flex justify-between items-end">
                            <div class="flex flex-col">
                                <span class="text-[8px] font-black text-gray-500 uppercase tracking-widest">Temps</span>
                                <span class="text-xs font-black text-white uppercase tracking-widest mt-1 italic">30 MINUTES</span>
                            </div>
                            <span class="text-4xl font-black text-[#D4AF37] Outfit tracking-tighter">3 000 <small class="text-[10px]">CFA</small></span>
                        </div>
                    </div>
                </div>

                {{-- Service 3 --}}
                <div class="reveal glass-card border-[#D4AF37]/30 p-10 overflow-hidden relative group" style="transition-delay: 200ms;">
                    <div class="absolute -top-16 -right-16 w-56 h-56 bg-[#D4AF37]/20 rounded-full blur-3xl"></div>
                    <div class="relative z-10">
                        <span class="text-5xl block mb-10 opacity-80">💆‍♂️</span>
                        <h3 class="text-2xl font-black text-[#D4AF37] Outfit uppercase tracking-tight mb-4 group-hover:text-white transition-colors">Soin Privilège</h3>
                        <p class="text-xs text-gray-400 font-medium mb-12 leading-relaxed italic uppercase tracking-widest">Soin du visage revitalisant & massage crânien.</p>
                        <div class="flex justify-between items-end">
                            <div class="flex flex-col">
                                <span class="text-[8px] font-black text-gray-500 uppercase tracking-widest">Temps</span>
                                <span class="text-xs font-black text-[#D4AF37] uppercase tracking-widest mt-1 italic">60 MINUTES</span>
                            </div>
                            <span class="text-4xl font-black text-[#D4AF37] Outfit tracking-tighter">10 000 <small class="text-[10px]">CFA</small></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Final CTA Section Midnight --}}
    <section class="py-40 bg-[#050505] flex justify-center text-center px-10 relative overflow-hidden">
        <div class="absolute top-0 left-0 w-full h-[1px] bg-gradient-to-r from-transparent via-[#D4AF37]/30 to-transparent"></div>
        <div class="max-w-4xl relative z-10 reveal">
            <h1 class="text-5xl md:text-9xl font-black text-white Outfit tracking-tighter uppercase mb-14 leading-[0.85]">
                ENTREZ DANS LE<br/><span class="gold-gradient-text">CERCLE PRIVÉ</span>
            </h1>
            <p class="text-[11px] font-black text-gray-400 uppercase tracking-[0.6em] mb-16 italic">Une expérience Grooming réservée aux connaisseurs</p>
            <a href="{{ route('register') }}" class="btn-premium px-16 py-6 text-lg Outfit inline-block">RÉSERVER MON SIÈGE</a>
        </div>
        {{-- Decorative Elements --}}
        <div class="absolute top-1/2 left-10 -translate-y-1/2 opacity-[0.03] pointer-events-none hidden xl:block">
            <span class="text-[200px] font-black text-[#D4AF37] Outfit">LO</span>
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
        <x-chat-box />
    </body>
</html>