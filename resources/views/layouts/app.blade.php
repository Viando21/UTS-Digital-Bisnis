<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'AmikomEventHub - Temukan Event Seru!')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'city': { 'blue': '#6CABDD', 'navy': '#1C2F5B' },
                    }
                }
            }
        }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="manifest" href="/manifest.json">
    <meta name="theme-color" content="#1C2F5B">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="AmikomEventHub">
    <link rel="apple-touch-icon" href="/img/icons/icon-192.svg">
    <style>
        * { scroll-behavior: smooth; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; -webkit-text-size-adjust: 100%; }
        input, textarea, select { font-size: 16px !important; }
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #f1f5f9; }
        ::-webkit-scrollbar-thumb { background: #6CABDD; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #1C2F5B; }

        .glass {
            background: rgba(255, 255, 255, 0.75);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
        }
        .glass-dark {
            background: rgba(28, 47, 91, 0.85);
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
        }

        @keyframes blob {
            0%, 100% { transform: translate(0px, 0px) scale(1); }
            33% { transform: translate(30px, -30px) scale(1.1); }
            66% { transform: translate(-20px, 20px) scale(0.9); }
        }
        @keyframes fade-up {
            from { opacity: 0; transform: translateY(24px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes pulse-glow {
            0%, 100% { box-shadow: 0 0 20px rgba(108, 171, 221, 0.3); }
            50% { box-shadow: 0 0 40px rgba(108, 171, 221, 0.6); }
        }
        @keyframes scroll {
            0% { transform: translateX(0); }
            100% { transform: translateX(-50%); }
        }
        .animate-blob { animation: blob 8s ease-in-out infinite; }
        .animation-delay-2000 { animation-delay: 2s; }
        .animation-delay-4000 { animation-delay: 4s; }
        .animate-fade-up { animation: fade-up 0.6s ease-out both; }
        .animate-pulse-glow { animation: pulse-glow 3s ease-in-out infinite; }
        .animate-scroll { animation: scroll 30s linear infinite; }
        .animate-scroll:hover { animation-play-state: paused; }
    </style>
</head>

<body class="bg-slate-50 text-slate-900 relative overflow-x-hidden">

    {{-- Decorative Background --}}
    <div class="fixed inset-0 pointer-events-none z-0 overflow-hidden">
        <div class="absolute -top-40 -right-40 w-96 h-96 bg-city-blue/5 rounded-full mix-blend-multiply filter blur-3xl animate-blob"></div>
        <div class="absolute top-1/3 -left-40 w-80 h-80 bg-city-navy/5 rounded-full mix-blend-multiply filter blur-3xl animate-blob animation-delay-2000"></div>
        <div class="absolute -bottom-40 right-1/4 w-96 h-96 bg-city-blue/5 rounded-full mix-blend-multiply filter blur-3xl animate-blob animation-delay-4000"></div>
    </div>

    {{-- Navigation --}}
    <nav class="glass sticky top-4 z-50 mx-4 mt-4 px-4 sm:px-6 py-2.5 sm:py-3 rounded-2xl border border-white/40 shadow-lg">
        <div class="flex items-center justify-between min-h-[44px]">
            <a href="/" class="flex items-center gap-2 group shrink-0">
                <div class="w-9 h-9 sm:w-10 sm:h-10 bg-city-navy rounded-xl flex items-center justify-center text-white font-bold text-lg sm:text-xl group-hover:scale-110 transition-transform">
                    AH</div>
                <span class="text-lg sm:text-xl font-bold tracking-tight hidden sm:block">AmikomEventHub</span>
            </a>

            <div class="hidden md:flex items-center gap-8 font-medium mx-4">
                <a href="/" class="{{ request()->routeIs('home') ? 'text-city-blue' : 'text-slate-600 hover:text-city-blue' }} transition whitespace-nowrap">Jelajahi</a>
                <a href="/#events" class="text-slate-600 hover:text-city-blue transition whitespace-nowrap">Kategori</a>
            </div>

            <div class="flex items-center gap-1.5 sm:gap-2 shrink-0 min-w-0">
                @guest
                <a href="{{ route('login.public') }}"
                    class="px-3 sm:px-5 py-2 sm:py-2.5 rounded-xl font-semibold text-xs sm:text-sm border-2 border-city-blue text-city-blue hover:bg-city-blue hover:text-white transition-all duration-200 whitespace-nowrap">
                    Masuk
                </a>
                <a href="{{ route('admin.register-organizer') }}"
                    class="px-3 sm:px-5 py-2 sm:py-2.5 bg-city-navy text-white rounded-xl font-semibold text-xs sm:text-sm hover:bg-blue-800 hover:shadow-lg transition-all duration-200 whitespace-nowrap">
                    Daftar
                </a>
                @else
                <span class="text-xs sm:text-sm font-medium text-slate-600 truncate max-w-[80px] sm:max-w-[120px]">{{ Auth::user()->name }}</span>
                <a href="{{ route('ticket') }}"
                    class="px-3 sm:px-4 py-2 bg-city-navy text-white rounded-xl font-semibold text-xs sm:text-sm hover:bg-blue-800 hover:shadow-lg transition-all duration-200 whitespace-nowrap">
                    Tiket Saya
                </a>
                <form action="{{ route('admin.logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit"
                        class="px-3 sm:px-4 py-2 border-2 border-rose-300 text-rose-500 rounded-xl font-semibold text-xs sm:text-sm hover:bg-rose-50 hover:border-rose-400 transition-all duration-200 whitespace-nowrap">
                        Keluar
                    </button>
                </form>
                @endguest
            </div>
        </div>
    </nav>

    {{-- Flash Messages --}}
    @if(session('success'))
    <div class="max-w-7xl mx-auto px-6 mt-6 relative z-10 animate-fade-up">
        <div class="bg-green-50 border-2 border-green-200 text-green-700 px-6 py-4 rounded-2xl font-semibold text-sm flex items-center justify-between shadow-sm">
            <span>{{ session('success') }}</span>
            <button onclick="this.parentElement.remove()" class="text-green-400 hover:text-green-600 text-xl leading-none">&times;</button>
        </div>
    </div>
    @endif
    @if(session('error'))
    <div class="max-w-7xl mx-auto px-6 mt-6 relative z-10 animate-fade-up">
        <div class="bg-red-50 border-2 border-red-200 text-red-600 px-6 py-4 rounded-2xl font-semibold text-sm flex items-center justify-between shadow-sm">
            <span>{{ session('error') }}</span>
            <button onclick="this.parentElement.remove()" class="text-red-400 hover:text-red-600 text-xl leading-none">&times;</button>
        </div>
    </div>
    @endif

    {{-- Page Content --}}
    <div class="relative z-10">
        @yield('content')
    </div>

    {{-- Footer --}}
    <footer class="relative z-10 bg-city-navy text-blue-100 pt-20 pb-8 px-6 mt-20">
        <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-city-blue via-white/30 to-city-blue"></div>
        <div class="max-w-7xl mx-auto">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12">
                <div class="space-y-4 md:col-span-2">
                    <div class="flex items-center gap-2">
                        <div class="w-10 h-10 bg-white rounded-xl flex items-center justify-center text-city-navy font-bold text-xl">AH</div>
                        <span class="text-2xl font-bold text-white">AmikomEventHub</span>
                    </div>
                    <p class="max-w-xs text-blue-200 leading-relaxed">Platform reservasi tiket event online terbaik untuk mahasiswa dan penyelenggara profesional.</p>
                    <div class="flex gap-4 pt-2">
                        <a href="#" class="w-10 h-10 bg-white/10 rounded-xl flex items-center justify-center hover:bg-white/20 transition"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z"/></svg></a>
                        <a href="#" class="w-10 h-10 bg-white/10 rounded-xl flex items-center justify-center hover:bg-white/20 transition"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.209c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/></svg></a>
                        <a href="#" class="w-10 h-10 bg-white/10 rounded-xl flex items-center justify-center hover:bg-white/20 transition"><svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0C5.373 0 0 5.373 0 12c0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23A11.509 11.509 0 0112 5.803c1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576C20.566 21.797 24 17.3 24 12c0-6.627-5.373-12-12-12z"/></svg></a>
                    </div>
                </div>
                <div>
                    <h4 class="text-white font-bold mb-6">Navigasi</h4>
                    <ul class="space-y-4">
                        <li><a href="/" class="hover:text-white transition">Home</a></li>
                        <li><a href="/#events" class="hover:text-white transition">Semua Event</a></li>
                        <li><a href="#" class="hover:text-white transition">Cara Bayar</a></li>
                        <li><button id="install-pwa" onclick="installPWA()" class="hidden w-full text-left px-4 py-2 bg-white/10 hover:bg-white/20 rounded-xl font-bold text-sm text-white transition flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v12m0 0l-4-4m4 4l4-4M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2"/></svg>
                            Install App
                        </button></li>
                    </ul>
                </div>
                <div>
                    <h4 class="text-white font-bold mb-6">Hubungi Kami</h4>
                    <ul class="space-y-4">
                         <li class="flex items-center gap-2"><svg class="w-4 h-4 text-blue-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg> support@eventtiket.com</li>
                        <li class="flex items-center gap-2"><svg class="w-4 h-4 text-blue-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg> +62 812 3456 7890</li>
                    </ul>
                </div>
            </div>
            <div class="max-w-7xl mx-auto pt-10 mt-10 border-t border-blue-800/50 text-center text-blue-200/80 text-sm">
                &copy; 2025 AmikomEventHub. Built with Laravel & Tailwind CSS.
            </div>
        </div>
    </footer>

    {{-- Scroll to top --}}
    <button onclick="window.scrollTo({top:0,behavior:'smooth'})"
        class="fixed bottom-8 right-8 z-50 w-12 h-12 bg-city-navy text-white rounded-2xl shadow-lg hover:bg-blue-800 hover:scale-110 transition-all duration-200 flex items-center justify-center opacity-0 pointer-events-none"
        id="scroll-top">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"/></svg>
    </button>
    <script>
        window.addEventListener('scroll', function() {
            const btn = document.getElementById('scroll-top');
            if (window.scrollY > 400) {
                btn.classList.remove('opacity-0', 'pointer-events-none');
                btn.classList.add('opacity-100');
            } else {
                btn.classList.remove('opacity-100');
                btn.classList.add('opacity-0', 'pointer-events-none');
            }
        });
    </script>

    <script>
        // Service Worker
        if ('serviceWorker' in navigator) {
            window.addEventListener('load', () => {
                navigator.serviceWorker.register('/service-worker.js');
            });
        }

        // PWA Install Prompt
        let deferredPrompt = null;
        window.addEventListener('beforeinstallprompt', (e) => {
            e.preventDefault();
            deferredPrompt = e;
            const btn = document.getElementById('install-pwa');
            if (btn) btn.classList.remove('hidden');
        });

        window.installPWA = function() {
            const btn = document.getElementById('install-pwa');
            if (!deferredPrompt) return;
            deferredPrompt.prompt();
            deferredPrompt.userChoice.then(() => {
                deferredPrompt = null;
                if (btn) btn.classList.add('hidden');
            });
        };
    </script>

</body>
</html>
