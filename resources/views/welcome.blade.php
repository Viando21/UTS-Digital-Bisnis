@extends('layouts.app')

@section('content')

{{-- Hero Section --}}
<section class="max-w-7xl mx-auto px-6 pt-20 pb-12 flex flex-col md:flex-row items-center gap-12">
    <div class="flex-1 space-y-8 animate-fade-up">
        <span class="inline-flex items-center gap-2 px-4 py-1.5 bg-city-blue/10 text-city-navy rounded-full text-sm font-bold uppercase tracking-wider border border-city-blue/20">
            <span class="w-2 h-2 bg-city-blue rounded-full animate-pulse"></span>
            #1 Event Platform
        </span>
        <h1 class="text-3xl sm:text-5xl md:text-7xl font-extrabold leading-tight">
            Temukan & Pesan <br class="hidden sm:block">
            <span class="text-transparent bg-clip-text bg-gradient-to-r from-city-blue to-blue-400">Tiket Event</span>
            <br class="hidden sm:block">Impianmu.
        </h1>
        <p class="text-lg text-slate-500 max-w-lg leading-relaxed">
            Dari konser musik hingga workshop teknologi, semua ada di genggamanmu. Pesan aman & cepat dengan Midtrans.
        </p>
        <div class="flex gap-4">
            <a href="#events"
                class="px-8 py-4 bg-city-navy text-white rounded-2xl font-bold text-lg shadow-xl shadow-blue-200/50 hover:shadow-2xl hover:shadow-blue-300/50 hover:-translate-y-1 transition-all duration-300">
                Mulai Jelajah
            </a>
            <a href="#"
                class="px-8 py-4 border-2 border-slate-200 rounded-2xl font-bold text-lg hover:border-city-navy hover:text-city-navy hover:bg-white transition-all duration-300">
                Cara Pesan
            </a>
        </div>
    </div>
    <div class="flex-1 relative animate-fade-up" style="animation-delay: 0.2s">
        <div class="absolute -top-10 -left-10 w-64 h-64 bg-city-blue/20 rounded-full mix-blend-multiply filter blur-3xl animate-blob"></div>
        <div class="absolute -bottom-10 -right-10 w-64 h-64 bg-purple-300/20 rounded-full mix-blend-multiply filter blur-3xl animate-blob animation-delay-2000"></div>
        <div class="relative z-10 bg-gradient-to-br from-city-blue/20 to-white p-3 rounded-[2.5rem] shadow-2xl">
            <img src="{{ asset('assets/concert.png') }}" alt="Concert"
                class="rounded-[2rem] w-full object-cover aspect-[4/5] object-center">
        </div>
        <div class="absolute -bottom-6 -left-6 glass p-5 rounded-2xl shadow-xl z-20 border border-white/60">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center text-green-600">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path>
                    </svg>
                </div>
                <div>
                    <p class="text-xs text-slate-500 font-bold uppercase">Terverifikasi</p>
                    <p class="font-bold text-sm">Pembayaran Aman via Midtrans</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Events Grid --}}
<section id="events" class="max-w-7xl mx-auto px-6 py-20">
    <div class="flex justify-between items-end mb-12 animate-fade-up">
        <div>
            <span class="text-city-blue font-bold uppercase tracking-widest text-sm">Daftar Event</span>
            <h2 class="text-4xl font-extrabold mt-2">Event Terdekat</h2>
            <p class="text-slate-500 font-medium mt-1">Jangan sampai ketinggalan acara seru minggu ini!</p>
        </div>
    </div>

    {{-- Category Filters --}}
    <div class="mb-10 flex flex-wrap gap-3 justify-center animate-fade-up">
        <a href="/"
            class="px-5 py-2.5 rounded-full font-semibold text-sm transition-all duration-200
                   {{ !request('category') ? 'bg-city-blue text-white shadow-lg shadow-blue-200 ring-2 ring-city-blue' : 'bg-white text-slate-600 border border-slate-200 hover:border-city-blue hover:text-city-blue hover:bg-blue-50' }}">
            Semua Kategori
        </a>
        @foreach($categories as $cat)
            <a href="/?category={{ $cat->slug }}"
                class="px-5 py-2.5 rounded-full font-semibold text-sm transition-all duration-200
                       {{ request('category') === $cat->slug ? 'bg-city-blue text-white shadow-lg shadow-blue-200 ring-2 ring-city-blue' : 'bg-white text-slate-600 border border-slate-200 hover:border-city-blue hover:text-city-blue hover:bg-blue-50' }}">
                {{ $cat->name }}
            </a>
        @endforeach
    </div>

    {{-- Event Cards --}}
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @foreach($events as $index => $event)
        <div class="group bg-white rounded-3xl border border-slate-100 shadow-sm hover:shadow-2xl transition-all duration-500 overflow-hidden animate-fade-up"
             style="animation-delay: {{ $index * 0.1 }}s">
            <div class="relative overflow-hidden aspect-[3/4]">
                <img src="{{ ($event->poster_path && Storage::disk('public')->exists($event->poster_path))
                    ? asset('storage/' . $event->poster_path)
                    : 'https://placehold.co/200x600/1C2F5B/6CABDD?text='.urlencode($event->title) }}"
                    alt="{{ $event->title }}"
                    class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-700">
                <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                <div class="absolute top-4 left-4 px-3 py-1.5 bg-white/95 backdrop-blur rounded-lg text-xs font-bold uppercase text-city-blue shadow-sm">
                    {{ $event->category->name }}
                </div>
                @if($event->date->isPast())
                <div class="absolute top-4 right-4 px-3 py-1.5 bg-rose-500 text-white rounded-lg text-xs font-bold uppercase shadow-sm">
                    Selesai
                </div>
                @endif
            </div>
            <div class="p-6">
                <div class="flex items-center gap-1 text-slate-500 text-xs mb-3">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                    <span>{{ \Carbon\Carbon::parse($event->date)->format('d M Y, H:i') }}</span>
                </div>
                <h3 class="text-lg font-bold mb-2 group-hover:text-city-blue transition line-clamp-2">{{ $event->title }}</h3>
                @if($event->organization)
                <div class="flex items-center gap-2 mb-2">
                    <div class="flex items-center gap-0.5">
                        @php $avg = round($event->averageRating() ?? 0); @endphp
                        @for($i = 1; $i <= 5; $i++)
                            <svg class="w-3.5 h-3.5 {{ $i <= $avg ? 'text-yellow-400' : 'text-slate-200' }}" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                            </svg>
                        @endfor
                    </div>
                    <span class="text-xs text-slate-500 font-medium">{{ number_format($event->averageRating() ?? 0, 1) }} ({{ $event->reviews->count() }})</span>
                </div>
                @endif
                <p class="text-xs text-slate-500 mb-4 flex items-center gap-1">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    {{ $event->location }}
                </p>
                <div class="flex justify-between items-center pt-4 border-t border-slate-100">
                    <div>
                        <span class="text-xs text-slate-500 font-medium">Mulai dari</span>
                        <p class="text-xl font-black text-city-navy">Rp {{ number_format($event->price, 0, ',', '.') }}</p>
                    </div>
                    <a href="{{ route('events.show', $event->id) }}"
                        class="px-5 py-2.5 bg-gradient-to-r from-city-blue to-blue-400 text-white rounded-xl font-bold text-sm hover:shadow-lg hover:shadow-blue-200/50 hover:-translate-y-0.5 transition-all duration-200">
                        Lihat Detail
                    </a>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</section>

{{-- Partners Section --}}
<section class="max-w-7xl mx-auto px-6 py-20">
    <div class="text-center mb-12 animate-fade-up">
        <span class="text-city-blue font-bold uppercase tracking-widest text-sm">Kolaborasi</span>
        <h2 class="text-4xl font-extrabold mt-2">Mitra & Pendukung</h2>
        <p class="text-slate-500 font-medium mt-1">Berkolaborasi dengan mitra terbaik untuk menghadirkan pengalaman event yang luar biasa.</p>
    </div>

    @if($partners->count() > 0)
    <div class="overflow-hidden [mask-image:linear-gradient(to_right,transparent,black_5%,black_95%,transparent)] animate-fade-up">
        <div class="flex gap-8 animate-scroll" style="width: max-content;">
            @foreach($partners as $partner)
            <div class="flex flex-col items-center gap-3 p-6 bg-white rounded-2xl border border-slate-100 shadow-sm hover:shadow-lg transition-shadow flex-shrink-0 w-[160px]">
                @if($partner->image_url)
                    <img src="{{ $partner->image_url }}" alt="{{ $partner->name }}" class="w-20 h-20 rounded-xl object-cover">
                @else
                    <div class="w-20 h-20 rounded-xl bg-gradient-to-br from-city-blue/20 to-blue-100 flex items-center justify-center text-city-blue font-bold text-lg">
                        {{ strtoupper(substr($partner->name, 0, 2)) }}
                    </div>
                @endif
                <p class="text-sm font-bold text-slate-700 text-center">{{ $partner->name }}</p>
            </div>
            @endforeach
            @foreach($partners as $partner)
            <div class="flex flex-col items-center gap-3 p-6 bg-white rounded-2xl border border-slate-100 shadow-sm hover:shadow-lg transition-shadow flex-shrink-0 w-[160px]">
                @if($partner->image_url)
                    <img src="{{ $partner->image_url }}" alt="{{ $partner->name }}" class="w-20 h-20 rounded-xl object-cover">
                @else
                    <div class="w-20 h-20 rounded-xl bg-gradient-to-br from-city-blue/20 to-blue-100 flex items-center justify-center text-city-blue font-bold text-lg">
                        {{ strtoupper(substr($partner->name, 0, 2)) }}
                    </div>
                @endif
                <p class="text-sm font-bold text-slate-700 text-center">{{ $partner->name }}</p>
            </div>
            @endforeach
        </div>
    </div>
    @else
    <p class="text-center text-slate-500">Belum ada mitra terdaftar.</p>
    @endif
</section>

@endsection
