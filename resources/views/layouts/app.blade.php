<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'BarberBook') }} | L'Excellence du Style</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@100..900&family=Inter:wght@100..900&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        @stack('styles')
    </head>
    <body class="font-sans antialiased text-gray-100 bg-[#0B0E14] selection:bg-[#D4AF37] selection:text-black">
        <div class="min-h-screen relative overflow-x-hidden">
            {{-- Luxury Dark & Gold Background --}}
            <div class="fixed inset-0 z-0 pointer-events-none">
                <div class="absolute top-0 right-0 w-[1000px] h-[1000px] bg-gradient-to-br from-[#D4AF37]/5 via-[#D4AF37]/2 to-transparent rounded-full blur-[150px] -translate-y-1/3 translate-x-1/3"></div>
                <div class="absolute bottom-0 left-0 w-[800px] h-[800px] bg-gradient-to-tr from-[#D4AF37]/5 via-transparent to-transparent rounded-full blur-[120px] translate-y-1/3 -translate-x-1/2"></div>
                <div class="absolute inset-0 bg-gradient-to-b from-[#0B0E14] via-[#050505]/50 to-[#050505]"></div>
            </div>

            @include('layouts.navigation')

            <!-- Page Content -->
            <main class="relative z-10 w-full">
                {{ $slot }}
            </main>

            {{-- Dark Professional Footer --}}
            <footer class="relative z-10 py-10 text-center border-t border-white/5 bg-[#050505]/80 backdrop-blur-sm">
                <p class="text-[10px] font-semibold text-gray-500 uppercase tracking-[0.5em]">L'Obsidienne Haute Coiffure © {{ date('Y') }}</p>
            </footer>
        </div>
        
        @stack('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const observerOptions = { threshold: 0.1 };
                const observer = new IntersectionObserver((entries) => {
                    entries.forEach(entry => {
                        if (entry.isIntersecting) {
                            entry.target.classList.add('visible');
                        }
                    });
                }, observerOptions);
                document.querySelectorAll('.reveal').forEach(el => observer.observe(el));
            });
        </script>
        <x-chat-box />
    </body>
</html>
