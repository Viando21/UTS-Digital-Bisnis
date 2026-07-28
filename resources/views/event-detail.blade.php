@extends('layouts.app')

@section('title', $event->title . ' - AmikomEventHub')

@section('content')
<main class="max-w-7xl mx-auto px-6 py-12 grid grid-cols-1 lg:grid-cols-3 gap-12">
    {{-- Left: Poster --}}
    <div class="lg:col-span-1 animate-fade-up">
        <div class="sticky top-32 space-y-6">
            <div class="bg-gradient-to-br from-city-blue/20 via-white to-blue-50 p-3 rounded-[2.5rem] shadow-xl">
                <img src="{{ ($event->poster_path && Storage::disk('public')->exists($event->poster_path))
                    ? asset('storage/' . $event->poster_path)
                    : 'https://placehold.co/200x600/1C2F5B/6CABDD?text='.urlencode($event->title) }}"
                    alt="{{ $event->title }}"
                    class="w-full rounded-[2rem] shadow-inner object-cover aspect-[3/4]">
            </div>
            <div class="p-6 bg-white rounded-3xl border border-slate-100 shadow-sm hover:shadow-md transition-shadow">
                <h4 class="font-bold mb-4 flex items-center gap-2">
                    <svg class="w-5 h-5 text-city-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                    </svg>
                    Penyelenggara
                </h4>
                @if($event->organization)
                <a href="{{ route('organizer.profile', $event->organization) }}" class="flex items-center gap-4 group">
                @else
                <div class="flex items-center gap-4">
                @endif
                    <div class="w-14 h-14 bg-gradient-to-br from-city-blue to-blue-400 rounded-full flex items-center justify-center text-white font-bold text-lg group-hover:scale-110 transition-transform shadow-md">
                        {{ strtoupper(substr($event->organization->name ?? 'ABP', 0, 2)) }}
                    </div>
                    <div>
                        <p class="font-bold text-slate-800 group-hover:text-city-blue transition">{{ $event->organization->name ?? 'Amikom Pusat' }}</p>
                        <p class="text-xs text-emerald-500 flex items-center gap-1">
                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            Verified Organizer
                        </p>
                    </div>
                @if($event->organization)
                </a>
                @else
                </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Right: Details --}}
    <div class="lg:col-span-2 space-y-12 animate-fade-up" style="animation-delay: 0.1s">
        <div class="space-y-4">
            <span class="inline-flex items-center gap-2 px-4 py-1.5 bg-city-blue/10 text-city-navy rounded-full text-sm font-bold uppercase tracking-wider border border-city-blue/20">
                <span class="w-1.5 h-1.5 bg-city-blue rounded-full"></span>
                {{ $event->category->name }}
            </span>
            <h1 class="text-4xl md:text-5xl font-black leading-tight">{{ $event->title }}</h1>
            <div class="flex flex-wrap gap-6 text-slate-500 font-medium">
                <div class="flex items-center gap-2 bg-white px-4 py-2 rounded-xl border border-slate-100 shadow-sm">
                    <svg class="w-5 h-5 text-city-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                    <span>{{ \Carbon\Carbon::parse($event->date)->format('d M Y, H:i') }}</span>
                </div>
                <div class="flex items-center gap-2 bg-white px-4 py-2 rounded-xl border border-slate-100 shadow-sm">
                    <svg class="w-5 h-5 text-city-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    <span>{{ $event->location }}</span>
                </div>
            </div>
        </div>

        <div class="prose prose-slate max-w-none">
            <h3 class="text-2xl font-bold mb-4 flex items-center gap-2">
                <svg class="w-6 h-6 text-city-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"></path>
                </svg>
                Deskripsi Event
            </h3>
            <p class="text-lg text-slate-600 leading-relaxed">{{ $event->description }}</p>
        </div>

        {{-- Price CTA --}}
        <div class="bg-gradient-to-br from-city-blue to-blue-500 rounded-[2.5rem] p-8 md:p-12 text-white shadow-2xl shadow-blue-200/50 relative overflow-hidden">
            <div class="absolute -right-20 -bottom-20 w-64 h-64 bg-white/10 rounded-full"></div>
            <div class="absolute -left-10 -top-10 w-32 h-32 bg-white/5 rounded-full"></div>
            <div class="absolute top-1/2 right-1/4 w-48 h-48 bg-white/5 rounded-full blur-xl"></div>
            <div class="relative z-10 flex flex-col md:flex-row justify-between items-center gap-8">
                <div>
                    <p class="text-blue-200 font-bold uppercase tracking-widest text-sm mb-2">Harga Tiket</p>
                    <h2 class="text-5xl font-black">Rp {{ number_format($event->price, 0, ',', '.') }} <span class="text-lg font-medium text-blue-200">/ orang</span></h2>
                    <p class="mt-4 text-blue-100 flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        Sisa stok: <span class="font-bold underline decoration-2 decoration-yellow-300/50">{{ $event->stock }} Tiket lagi!</span>
                    </p>
                </div>
                <a href="{{ route('checkout.create', $event->id) }}"
                    class="inline-block px-10 py-5 bg-city-navy text-white rounded-2xl font-black text-xl hover:bg-blue-800 hover:scale-105 hover:shadow-2xl transition-all duration-300 shadow-xl whitespace-nowrap">
                    <span class="flex items-center gap-2">
                        Pesan Sekarang
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                    </span>
                </a>
            </div>
        </div>

        {{-- Reviews Section --}}
        <div class="space-y-6">
            <div class="flex items-center gap-4">
                <h3 class="text-2xl font-black">Ulasan & Rating</h3>
                <div class="flex items-center gap-1">
                    @for($i = 1; $i <= 5; $i++)
                        <svg class="w-5 h-5 {{ $i <= round($event->averageRating()) ? 'text-yellow-400' : 'text-slate-200' }}" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                        </svg>
                    @endfor
                    <span class="ml-2 text-sm font-bold text-slate-500">({{ $event->reviews->count() }} ulasan)</span>
                </div>
            </div>
            @forelse($event->reviews as $review)
            <div class="bg-white rounded-2xl border border-slate-100 p-5 shadow-sm hover:shadow-md transition-shadow">
                <div class="flex items-center gap-3 mb-2">
                    <img src="{{ $review->user->avatar ?? 'https://ui-avatars.com/api/?name='.urlencode($review->user->name).'&background=6CABDD&color=1C2F5B' }}"
                        alt="" class="w-10 h-10 rounded-full ring-2 ring-city-blue/20">
                    <div>
                        <p class="font-bold text-sm">{{ $review->user->name }}</p>
                        <div class="flex items-center gap-0.5">
                            @for($i = 1; $i <= 5; $i++)
                                <svg class="w-4 h-4 {{ $i <= $review->rating ? 'text-yellow-400' : 'text-slate-200' }}" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                            @endfor
                        </div>
                    </div>
                </div>
                @if($review->review)
                    <p class="text-slate-600 text-sm pl-13 border-l-2 border-city-blue/30 ml-13 pl-4 mt-2 italic">"{{ $review->review }}"</p>
                @endif
            </div>
            @empty
            <div class="bg-white rounded-2xl border border-slate-100 p-8 text-center">
                <div class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-3">
                    <svg class="w-8 h-8 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                    </svg>
                </div>
                <p class="text-slate-500 font-medium">Belum ada ulasan untuk acara ini.</p>
                <p class="text-slate-500 text-sm mt-1">Jadilah yang pertama memberikan ulasan!</p>
            </div>
            @endforelse
        </div>

        {{-- Review Form --}}
        @auth
            @if(!$event->reviews->where('user_id', Auth::id())->first())
            <div class="bg-white rounded-2xl border border-slate-100 p-6 shadow-sm">
                <h3 class="text-xl font-bold mb-4 flex items-center gap-2">
                    <svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                    </svg>
                    Berikan Ulasan
                </h3>
                <form action="{{ route('events.review', $event->id) }}" method="POST" class="space-y-4">
                    @csrf
                    <div x-data="{ rating: {{ old('rating', 0) }} }">
                        <label class="block text-sm font-bold text-slate-700 mb-2">Rating</label>
                        <div class="flex gap-1">
                            <template x-for="star in 5" :key="star">
                                <button type="button" @click="rating = star"
                                    class="p-0.5 transition-all duration-150 hover:scale-110 focus:outline-none">
                                    <svg :class="rating >= star ? 'text-yellow-400' : 'text-slate-200 hover:text-yellow-300'"
                                        class="w-8 h-8 transition-colors" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                    </svg>
                                </button>
                            </template>
                            <input type="hidden" name="rating" :value="rating">
                        </div>
                        @error('rating')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                        <p class="text-xs text-slate-500 mt-1" x-show="rating > 0" x-text="'Rating: ' + rating + ' / 5'"></p>
                        <p class="text-xs text-slate-500 mt-1" x-show="rating == 0" x-cloak>Silakan pilih rating bintang</p>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Testimoni (opsional)</label>
                        <textarea name="review" rows="3" class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-city-blue outline-none transition font-medium @error('review') border-red-300 @enderror" placeholder="Bagikan pengalaman Anda...">{{ old('review') }}</textarea>
                        @error('review')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <button type="submit" class="px-8 py-3 bg-gradient-to-r from-city-navy to-blue-800 text-white rounded-2xl font-bold hover:shadow-lg hover:shadow-blue-200/30 transition-all duration-200">Kirim Ulasan</button>
                </form>
            </div>
            @endif
        @endauth

        {{-- Policy --}}
        <div class="space-y-4">
            <h3 class="text-xl font-bold flex items-center gap-2">
                <svg class="w-5 h-5 text-city-blue" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                </svg>
                Kebijakan Tiket
            </h3>
            <ul class="space-y-3">
                <li class="flex items-start gap-3 p-4 bg-white rounded-2xl border border-slate-100 shadow-sm">
                    <div class="w-8 h-8 bg-green-100 rounded-xl flex items-center justify-center text-green-600 flex-shrink-0 mt-0.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                    </div>
                    <div>
                        <p class="font-bold text-sm text-slate-800">E-Ticket Otomatis</p>
                        <p class="text-sm text-slate-500">Dikirimkan otomatis setelah pembayaran berhasil.</p>
                    </div>
                </li>
                <li class="flex items-start gap-3 p-4 bg-white rounded-2xl border border-slate-100 shadow-sm">
                    <div class="w-8 h-8 bg-green-100 rounded-xl flex items-center justify-center text-green-600 flex-shrink-0 mt-0.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                    </div>
                    <div>
                        <p class="font-bold text-sm text-slate-800">Check-in Mudah</p>
                        <p class="text-sm text-slate-500">Tiket dapat discan di pintu masuk (Check-in).</p>
                    </div>
                </li>
                <li class="flex items-start gap-3 p-4 bg-white rounded-2xl border border-slate-100 shadow-sm">
                    <div class="w-8 h-8 bg-red-100 rounded-xl flex items-center justify-center text-red-500 flex-shrink-0 mt-0.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div>
                        <p class="font-bold text-sm text-slate-800">Non-Refundable</p>
                        <p class="text-sm text-slate-500">Tiket yang sudah dibeli tidak dapat direfund.</p>
                    </div>
                </li>
            </ul>
        </div>
    </div>
</main>
@endsection
