<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Ticket - AmikomEventHub</title>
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
        @media print {
            body { background: #f8fafc !important; }
            .no-print { display: none !important; }
        }
        @keyframes fade-up {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-fade-up { animation: fade-up 0.6s ease-out both; }
    </style>
</head>

<body class="bg-gradient-to-br from-city-blue/20 via-slate-50 to-blue-50 min-h-screen flex items-center justify-center p-6">

    <div class="max-w-md w-full animate-fade-up">
        {{-- Success Banner --}}
        <div class="text-center mb-8">
            <div class="w-20 h-20 bg-gradient-to-br from-green-400 to-emerald-500 rounded-full flex items-center justify-center mx-auto mb-4 shadow-lg animate-pulse-glow">
                <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"></path>
                </svg>
            </div>
            <h1 class="text-3xl font-black text-slate-900">Pembayaran Berhasil!</h1>
            <p class="text-slate-500 mt-2">Tiket Anda telah terbit dan siap digunakan.</p>
        </div>

        {{-- Ticket Card --}}
        <div class="bg-white rounded-[2.5rem] overflow-hidden shadow-2xl relative">
            {{-- Gradient Header --}}
            <div class="bg-gradient-to-r from-city-navy via-blue-800 to-city-navy p-8 text-center relative">
                <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-city-blue via-white/50 to-city-blue"></div>
                <p class="text-city-blue font-bold uppercase tracking-[0.2em] text-xs mb-2">E-Ticket Resmi</p>
                <h2 class="text-2xl font-black text-white leading-tight">Jazz Night 2024: A Celebration of Music</h2>

                {{-- Perforated edges --}}
                <div class="absolute -left-4 bottom-0 w-8 h-8 bg-gradient-to-br from-city-blue/20 via-slate-50 to-white rounded-full border-4 border-white"></div>
                <div class="absolute -right-4 bottom-0 w-8 h-8 bg-gradient-to-br from-city-blue/20 via-slate-50 to-white rounded-full border-4 border-white"></div>
            </div>

            {{-- Dashed separator --}}
            <div class="relative">
                <div class="border-b-4 border-dashed border-slate-100 mx-8"></div>
                <div class="absolute -left-4 -top-4 w-8 h-8 bg-gradient-to-br from-city-blue/20 via-slate-50 to-white rounded-full border-4 border-white"></div>
                <div class="absolute -right-4 -top-4 w-8 h-8 bg-gradient-to-br from-city-blue/20 via-slate-50 to-white rounded-full border-4 border-white"></div>
            </div>

            {{-- Ticket Body --}}
            <div class="p-8 space-y-8">
                <div class="grid grid-cols-2 gap-6">
                    <div>
                        <p class="text-slate-500 text-xs font-bold uppercase mb-1">Nama Pembeli</p>
                        <p class="font-bold text-lg">Donni Prabowo</p>
                    </div>
                    <div>
                        <p class="text-slate-500 text-xs font-bold uppercase mb-1">Tanggal & Waktu</p>
                        <p class="font-bold text-lg">16 Nov, 19:30</p>
                    </div>
                    <div>
                        <p class="text-slate-500 text-xs font-bold uppercase mb-1">Order ID</p>
                        <p class="font-mono font-bold">TRX-99210</p>
                    </div>
                    <div>
                        <p class="text-slate-500 text-xs font-bold uppercase mb-1">Lokasi</p>
                        <p class="font-bold">Blue Note Lounge</p>
                    </div>
                </div>

                {{-- QR Code --}}
                <div class="bg-gradient-to-br from-slate-50 to-blue-50 p-6 rounded-3xl flex flex-col items-center border border-slate-100">
                    <p class="text-slate-500 text-xs font-bold uppercase mb-4 tracking-wider">Scan QR untuk Check-in</p>
                    <div class="w-44 h-44 bg-white p-3 rounded-2xl shadow-inner flex items-center justify-center border border-slate-200">
                        <div class="w-full h-full grid grid-cols-4 grid-rows-4 gap-1 p-2">
                            <div class="bg-slate-900 rounded-sm"></div>
                            <div class="bg-white rounded-sm"></div>
                            <div class="bg-slate-900 rounded-sm"></div>
                            <div class="bg-slate-900 rounded-sm"></div>
                            <div class="bg-white rounded-sm"></div>
                            <div class="bg-slate-900 rounded-sm"></div>
                            <div class="bg-white rounded-sm"></div>
                            <div class="bg-white rounded-sm"></div>
                            <div class="bg-slate-900 rounded-sm"></div>
                            <div class="bg-white rounded-sm"></div>
                            <div class="bg-slate-900 rounded-sm"></div>
                            <div class="bg-slate-900 rounded-sm"></div>
                            <div class="bg-slate-900 rounded-sm"></div>
                            <div class="bg-white rounded-sm"></div>
                            <div class="bg-slate-900 rounded-sm"></div>
                            <div class="bg-white rounded-sm"></div>
                        </div>
                    </div>
                    <p class="mt-4 font-mono font-bold text-slate-800 tracking-wider">TKT-001293848</p>
                </div>
            </div>

            {{-- Actions --}}
            <div class="px-8 pb-8 space-y-3 no-print">
                <button onclick="window.print()"
                    class="w-full py-4 bg-gradient-to-r from-city-navy to-blue-800 text-white rounded-2xl font-bold shadow-lg hover:shadow-xl hover:-translate-y-0.5 active:scale-95 transition-all">
                    <span class="flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                        Cetak / Simpan PDF
                    </span>
                </button>
                <a href="/"
                    class="block text-center py-3 text-slate-500 font-bold hover:text-city-blue transition">Kembali ke Beranda</a>
            </div>
        </div>
    </div>

</body>
</html>
