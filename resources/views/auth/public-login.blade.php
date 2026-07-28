<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - AmikomEventHub</title>
    <script src="https://cdn.tailwindcss.com"></script>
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
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        @keyframes blob {
            0%, 100% { transform: translate(0px, 0px) scale(1); }
            33% { transform: translate(30px, -30px) scale(1.1); }
            66% { transform: translate(-20px, 20px) scale(0.9); }
        }
        @keyframes fade-up {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-blob { animation: blob 8s ease-in-out infinite; }
        .animation-delay-2000 { animation-delay: 2s; }
        .animate-fade-up { animation: fade-up 0.6s ease-out both; }
    </style>
</head>
<body class="bg-city-navy min-h-screen flex items-center justify-center p-6 relative overflow-hidden">
    {{-- Decorative blobs --}}
    <div class="absolute -top-40 -right-40 w-96 h-96 bg-white/5 rounded-full mix-blend-multiply filter blur-3xl animate-blob"></div>
    <div class="absolute -bottom-40 -left-40 w-96 h-96 bg-city-blue/10 rounded-full mix-blend-multiply filter blur-3xl animate-blob animation-delay-2000"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-gradient-to-br from-city-blue/5 to-transparent rounded-full blur-3xl"></div>

    <div class="max-w-md w-full animate-fade-up">
        <div class="bg-white/95 backdrop-blur text-slate-900 rounded-[2rem] p-10 shadow-2xl relative">
            {{-- Logo --}}
            <div class="text-center mb-8">
                <div class="w-16 h-16 bg-gradient-to-br from-city-navy to-blue-800 rounded-2xl flex items-center justify-center text-white font-bold text-2xl mx-auto mb-4 shadow-lg">
                    AH
                </div>
                <h1 class="text-2xl font-black">Masuk ke AmikomEventHub</h1>
                <p class="text-slate-500 mt-1">Masuk untuk mulai memesan tiket</p>
            </div>

            {{-- Google Button --}}
            <a href="{{ route('auth.google') }}"
                class="flex items-center justify-center gap-3 w-full px-6 py-4 border-2 border-slate-200 rounded-2xl text-sm font-bold text-slate-700 hover:bg-slate-50 hover:border-city-blue hover:shadow-md transition-all duration-200 group">
                <svg class="w-5 h-5" viewBox="0 0 24 24">
                    <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92a5.06 5.06 0 01-2.2 3.32v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.1z"/>
                    <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                    <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                    <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                </svg>
                <span>Continue with Google</span>
                <svg class="w-4 h-4 ml-auto text-slate-300 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
            </a>

            {{-- Footer --}}
            <p class="text-center text-xs text-slate-500 mt-8">
                Dengan masuk, Anda menyetujui <a href="#" class="text-city-blue font-medium hover:underline">Syarat & Ketentuan</a>
            </p>
        </div>
    </div>
</body>
</html>
