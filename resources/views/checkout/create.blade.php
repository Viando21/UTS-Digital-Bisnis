 @extends('layouts.app')
 @section('title', 'Checkout - ' . $event->title)
 @section('content')
 <main class="max-w-3xl mx-auto px-6 py-20">
     <div class="mb-12 animate-fade-up">
         <a href="{{ route('events.show', $event->id) }}" class="text-city-blue font-bold flex items-center gap-2 hover:gap-3 transition-all mb-6">
             <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
             </svg>
             Kembali ke Event
         </a>
         <h1 class="text-4xl font-extrabold">Checkout</h1>
         <p class="text-slate-500 mt-2">Lengkapi data Anda untuk mendapatkan tiket.</p>
     </div>

     @if(session('error'))
     <div class="mb-6 p-4 bg-red-50 border-2 border-red-200 text-red-600 rounded-2xl font-bold shadow-sm animate-fade-up">
         {{ session('error') }}
     </div>
     @endif

     <div class="grid grid-cols-1 gap-8">
         {{-- Summary Card --}}
         <div class="bg-white rounded-3xl border border-slate-200 p-8 shadow-sm animate-fade-up">
             <h3 class="text-xl font-bold mb-6 border-b border-slate-100 pb-4 flex items-center gap-2">
                 <svg class="w-5 h-5 text-city-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                     <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                 </svg>
                 Pesanan Anda
             </h3>
             <div class="flex gap-6 items-start">
                 <img src="{{ ($event->poster_path && Storage::disk('public')->exists($event->poster_path))
                  ? asset('storage/' . $event->poster_path)
                  : 'https://placehold.co/200x200/1C2F5B/6CABDD?text='.urlencode($event->title) }}"
                     alt="Event" class="w-24 h-24 rounded-2xl object-cover shadow-sm">
                 <div>
                     <h4 class="font-extrabold text-lg">{{ $event->title }}</h4>
                      <p class="text-slate-500 text-sm">{{ $event->date?->format('d M Y') ?? 'TBD' }} • {{ $event->location }}</p>
                      <p class="text-city-blue font-bold mt-2">1 x @if((int)$event->price === 0) <span class="text-green-600">Gratis</span> @else Rp {{ number_format($event->price, 0, ',', '.') }} @endif</p>
                 </div>
             </div>
              <div class="mt-8 pt-6 border-t border-slate-100 space-y-3">
                  <div class="flex justify-between text-slate-500">
                      <span>Harga Tiket</span>
                      <span>@if((int)$event->price === 0) <span class="text-green-600 font-bold">Gratis</span> @else Rp {{ number_format($event->price, 0, ',', '.') }} @endif</span>
                  </div>
                  @if((int)$event->price > 0)
                  <div class="flex justify-between text-slate-500">
                      <span>Biaya Layanan</span>
                      <span>Rp 5.000</span>
                  </div>
                  @endif
                  <div class="flex justify-between text-2xl font-black mt-4 pt-4 border-t border-slate-200">
                      <span>Total Bayar</span>
                      <span class="text-city-blue">@if((int)$event->price === 0) <span class="text-green-600">Gratis</span> @else Rp {{ number_format($event->price + 5000, 0, ',', '.') }} @endif</span>
                  </div>
              </div>
         </div>

         {{-- Form Card --}}
          <div class="bg-white rounded-3xl border border-slate-200 p-8 shadow-sm animate-fade-up" style="animation-delay: 0.1s">
              <h3 class="text-xl font-bold mb-6 flex items-center gap-2">
                  <svg class="w-5 h-5 text-city-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                  </svg>
                  Data Pemesan
              </h3>

              @auth
                  <div class="mb-6 p-4 bg-gradient-to-r from-green-50 to-emerald-50 border border-green-200 rounded-2xl flex items-center gap-4">
                      <img src="{{ Auth::user()->avatar ?? 'https://ui-avatars.com/api/?name='.urlencode(Auth::user()->name).'&background=6CABDD&color=1C2F5B' }}"
                          alt="" class="w-12 h-12 rounded-full ring-2 ring-green-200">
                      <div>
                          <p class="font-bold">{{ Auth::user()->name }}</p>
                          <p class="text-sm text-slate-500">{{ Auth::user()->email }}</p>
                      </div>
                  </div>
              @endauth

              @guest
                  <div class="mb-6 p-6 bg-gradient-to-r from-slate-50 to-blue-50 border border-slate-200 rounded-2xl">
                      <p class="text-sm font-bold text-slate-600 mb-4">Login cepat dengan Google untuk mempermudah pemesanan:</p>
                      <a href="{{ route('auth.google') }}"
                          class="flex items-center justify-center gap-3 w-full py-3.5 bg-white border-2 border-slate-200 rounded-2xl font-bold text-slate-700 hover:bg-white hover:border-city-blue hover:shadow-md transition-all">
                          <svg class="w-5 h-5" viewBox="0 0 24 24">
                              <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92a5.06 5.06 0 01-2.2 3.32v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.1z"/>
                              <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                              <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                              <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                          </svg>
                          Continue with Google
                      </a>
                      <p class="text-xs text-slate-500 mt-4 text-center">Atau isi manual form di bawah</p>
                  </div>
              @endguest

              <form action="{{ route('checkout.store', $event->id) }}" method="POST" class="space-y-6">
                  @csrf
                  <div>
                      <label class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-wide">Nama Lengkap</label>
                      <input type="text" name="customer_name" placeholder="Masukkan nama sesuai identitas"
                          class="w-full px-5 py-4 bg-white border-2 border-slate-100 rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-city-blue outline-none transition font-medium"
                          required value="{{ old('customer_name', Auth::user()->name ?? '') }}">
                  </div>
                  <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                      <div>
                          <label class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-wide">Email Aktif</label>
                          <input type="email" name="customer_email" placeholder="contoh@gmail.com"
                              class="w-full px-5 py-4 bg-white border-2 border-slate-100 rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-city-blue outline-none transition font-medium"
                              required value="{{ old('customer_email', Auth::user()->email ?? '') }}">
                          <p class="text-[10px] text-slate-500 mt-2 font-bold uppercase tracking-tighter">*E-Ticket akan dikirim ke email ini</p>
                      </div>
                      <div>
                          <label class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-wide">No. WhatsApp</label>
                          <input type="tel" name="customer_phone" placeholder="08xxxxxxx"
                              class="w-full px-5 py-4 bg-white border-2 border-slate-100 rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-city-blue outline-none transition font-medium"
                              required value="{{ old('customer_phone', Auth::user()->phone ?? '') }}">
                      </div>
                  </div>

                  <button type="submit"
                      class="w-full py-5 bg-gradient-to-r from-city-navy to-blue-800 text-white rounded-2xl font-black text-xl shadow-xl shadow-blue-200/30 hover:shadow-2xl hover:shadow-blue-300/30 hover:-translate-y-0.5 active:scale-95 transition-all duration-200">
                      @if((int)$event->price === 0) Daftar Gratis @else Lanjut Pembayaran @endif
                  </button>
                  <p class="text-center text-xs text-slate-500">Dengan menekan tombol di atas, Anda menyetujui Syarat & Ketentuan kami.</p>
              </form>
          </div>

     </div>
 </main>
 @endsection
