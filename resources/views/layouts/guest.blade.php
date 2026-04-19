<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'BarberBook') }} | Authentification Elite</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@100..900&family=Inter:wght@100..900&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            .Outfit { font-family: 'Outfit', sans-serif; }
            
            /* Animation d'entrée douce pour les formulaires */
            .reveal { 
                opacity: 0; 
                transform: translateY(20px); 
                transition: all 0.8s cubic-bezier(0.4, 0, 0.2, 1); 
            }
            .reveal.visible { 
                opacity: 1; 
                transform: translateY(0); 
            }

            /* Personnalisation de la barre de défilement (Scrollbar) */
            ::-webkit-scrollbar { width: 8px; }
            ::-webkit-scrollbar-track { background: #0f172a; }
            ::-webkit-scrollbar-thumb { 
                background: #334155; 
                border-radius: 10px; 
            }
            ::-webkit-scrollbar-thumb:hover { background: #3b82f6; }
        </style>
    </head>
    <body class="font-sans antialiased text-gray-100 bg-[#0B0E14] selection:bg-[#D4AF37]/30 selection:text-[#B8860B]">
        
        {{-- Arrière-plan animé et fixe --}}
        <div class="fixed inset-0 z-0 overflow-hidden pointer-events-none">
            {{-- Spots de lumière --}}
            <div class="absolute -top-[10%] -left-[10%] w-[50%] h-[50%] bg-[#D4AF37]/10 rounded-full blur-[120px] animate-pulse"></div>
            <div class="absolute top-[20%] right-[0%] w-[40%] h-[40%] bg-[#B8860B]/5 rounded-full blur-[100px]"></div>
            <div class="absolute -bottom-[10%] left-[20%] w-[50%] h-[50%] bg-[#D4AF37]/5 rounded-full blur-[120px]"></div>
            
            {{-- Overlay de grain ou texture (Optionnel pour le côté premium) --}}
            <div class="absolute inset-0 bg-[url('https://grainy-gradients.vercel.app/noise.svg')] opacity-20 brightness-100 contrast-150"></div>
        </div>

        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-10 sm:pt-0 relative z-10 px-6 pb-10">
            {{-- Logo --}}
            <div class="mb-12 reveal visible">
                <a href="/" class="group flex flex-col items-center gap-3">
                    <div class="w-16 h-16 bg-gradient-to-br from-[#D4AF37] via-[#B8860B] to-[#D4AF37] rounded-2xl flex items-center justify-center shadow-[0_0_30px_-5px_rgba(212,175,55,0.5)] group-hover:rotate-6 group-hover:scale-110 transition-all duration-500">
                        <span class="text-black font-black text-3xl">L</span>
                    </div>
                    <span class="text-2xl font-black text-white Outfit uppercase tracking-[0.3em]">
                        L'Obsi<span class="text-[#D4AF37]">dienne</span>
                    </span>
                </a>
            </div>

            {{-- Conteneur du Slot (Login/Register) --}}
            <div class="w-full sm:max-w-md reveal visible">
                <div class="relative group">
                    {{-- Effet de lueur derrière la carte --}}
                    <div class="absolute -inset-1 bg-gradient-to-r from-[#D4AF37] to-[#B8860B] rounded-2xl blur opacity-20 group-hover:opacity-40 transition duration-1000"></div>
                    
                    <div class="relative p-8 md:p-12 bg-[#050505]/80 backdrop-blur-xl border border-[#D4AF37]/10 shadow-2xl rounded-2xl">
                        {{ $slot }}
                    </div>
                </div>
            </div>

            {{-- Footer d'authentification --}}
            <div class="mt-12 text-center reveal visible" style="transition-delay: 200ms;">
                <p class="text-[10px] font-bold text-gray-500 uppercase tracking-[0.4em] mb-4">Propulsé par l'IA & Groq SDK</p>
                <div class="flex items-center justify-center gap-3">
                    <div class="h-[1px] w-8 bg-gradient-to-r from-transparent to-gray-700"></div>
                    <span class="text-gray-600 Outfit text-xs italic">Brondon Landry Studio</span>
                    <div class="h-[1px] w-8 bg-gradient-to-l from-transparent to-gray-700"></div>
                </div>
            </div>
        </div>

        {{-- Script pour s'assurer que les éléments 'reveal' s'affichent bien --}}
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const reveals = document.querySelectorAll('.reveal');
                reveals.forEach((el, index) => {
                    setTimeout(() => {
                        el.classList.add('visible');
                    }, 100 * index);
                });
            });
        </script>
        <x-chat-box />
    </body>
</html>