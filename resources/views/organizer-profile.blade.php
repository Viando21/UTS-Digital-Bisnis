@extends('layouts.app')

@section('title', $organization->name . ' - AmikomEventHub')

@section('content')
<main class="max-w-7xl mx-auto px-6 py-12">
    <div class="mb-8 animate-fade-up">
        <a href="{{ url()->previous() }}" class="text-city-blue font-bold flex items-center gap-2 hover:gap-3 transition-all">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
            Kembali
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
        {{-- Sidebar --}}
        <div class="lg:col-span-1 animate-fade-up">
            <div class="sticky top-32 space-y-6">
                <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-8 text-center relative overflow-hidden">
                    <div class="absolute -top-10 -right-10 w-24 h-24 bg-city-blue/10 rounded-full"></div>
                    <div class="absolute -bottom-10 -left-10 w-24 h-24 bg-city-navy/5 rounded-full"></div>
                    <div class="relative">
                        <div class="w-20 h-20 bg-gradient-to-br from-city-blue to-blue-400 rounded-full flex items-center justify-center text-white font-bold text-3xl mx-auto mb-4 shadow-lg">
                            {{ strtoupper(substr($organization->name, 0, 2)) }}
                        </div>
                        <h1 class="text-2xl font-black">{{ $organization->name }}</h1>
                        @if($organization->description)
                            <p class="text-slate-500 mt-2 text-sm">{{ $organization->description }}</p>
                        @endif
                    </div>
                </div>

                <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-8">
                    <div class="grid grid-cols-2 gap-6 text-center">
                        <div class="p-4 bg-gradient-to-b from-city-blue/5 to-transparent rounded-2xl">
                            <p class="text-3xl font-black text-city-blue">{{ $events->count() + $pastEvents->count() }}</p>
                            <p class="text-xs text-slate-500 font-bold uppercase mt-1">Total Event</p>
                        </div>
                        <div class="p-4 bg-gradient-to-b from-yellow-50 to-transparent rounded-2xl">
                            <p class="text-3xl font-black text-city-blue">{{ $totalReviews }}</p>
                            <p class="text-xs text-slate-500 font-bold uppercase mt-1">Ulasan</p>
                        </div>
                    </div>
                    @if($averageRating > 0)
                    <div class="mt-6 pt-6 border-t border-slate-100 text-center">
                        <p class="text-sm text-slate-500 font-bold uppercase mb-3">Rating Rata-rata</p>
                        <div class="flex items-center justify-center gap-1">
                            @for($i = 1; $i <= 5; $i++)
                                <svg class="w-6 h-6 {{ $i <= round($averageRating) ? 'text-yellow-400' : 'text-slate-200' }}" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                            @endfor
                        </div>
                        <p class="text-2xl font-black text-slate-700 mt-2">{{ $averageRating }} <span class="text-sm font-medium text-slate-500">/ 5</span></p>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Main --}}
        <div class="lg:col-span-2 space-y-12 animate-fade-up" style="animation-delay: 0.1s">
            @if($events->count() > 0)
            <div>
                <h2 class="text-2xl font-black mb-6 flex items-center gap-2">
                    <span class="w-1.5 h-6 bg-city-blue rounded-full"></span>
                    Event Mendatang
                </h2>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach($events as $event)
                    <a href="{{ route('events.show', $event->id) }}" class="group bg-white rounded-3xl border border-slate-100 shadow-sm hover:shadow-xl transition-all overflow-hidden">
                        <div class="aspect-[3/2] bg-slate-100 overflow-hidden relative">
                            <img src="{{ ($event->poster_path && Storage::disk('public')->exists($event->poster_path))
                                ? asset('storage/' . $event->poster_path)
                                : 'https://placehold.co/400x300/1C2F5B/6CABDD?text='.urlencode($event->title) }}"
                                alt="" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                            <div class="absolute top-3 left-3 px-2.5 py-1 bg-white/90 backdrop-blur rounded-lg text-xs font-bold text-city-blue">
                                {{ $event->category->name }}
                            </div>
                        </div>
                        <div class="p-5">
                            <h3 class="font-bold text-lg group-hover:text-city-blue transition">{{ $event->title }}</h3>
                            <p class="text-xs text-slate-500 mt-1 flex items-center gap-1">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                {{ \Carbon\Carbon::parse($event->date)->format('d M Y, H:i') }} • {{ $event->location }}
                            </p>
                            <p class="font-black text-city-navy mt-3">Rp {{ number_format($event->price, 0, ',', '.') }}</p>
                        </div>
                    </a>
                    @endforeach
                </div>
            </div>
            @endif

            @if($pastEvents->count() > 0)
            <div>
                <h2 class="text-2xl font-black mb-6 flex items-center gap-2">
                    <span class="w-1.5 h-6 bg-yellow-400 rounded-full"></span>
                    Event Sebelumnya & Ulasan
                </h2>
                @foreach($pastEvents as $event)
                <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-6 mb-6 hover:shadow-md transition-shadow">
                    <div class="flex items-start justify-between mb-4">
                        <div>
                            <h3 class="font-bold text-lg">{{ $event->title }}</h3>
                            <p class="text-xs text-slate-500">{{ \Carbon\Carbon::parse($event->date)->format('d M Y') }}</p>
                        </div>
                        @if($event->reviews->count() > 0)
                        <div class="flex items-center gap-1 bg-slate-50 px-3 py-1.5 rounded-xl">
                            @for($i = 1; $i <= 5; $i++)
                                <svg class="w-4 h-4 {{ $i <= round($event->averageRating()) ? 'text-yellow-400' : 'text-slate-200' }}" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                            @endfor
                            <span class="ml-1 text-sm font-bold text-slate-500">{{ $event->reviews->count() }}</span>
                        </div>
                        @endif
                    </div>

                    @forelse($event->reviews->take(3) as $review)
                    <div class="bg-gradient-to-r from-slate-50 to-white rounded-2xl p-4 mb-3 border border-slate-50">
                        <div class="flex items-center gap-2 mb-1">
                            <img src="{{ $review->user->avatar ?? 'https://ui-avatars.com/api/?name='.urlencode($review->user->name).'&background=6CABDD&color=1C2F5B' }}" alt="" class="w-7 h-7 rounded-full">
                            <span class="font-bold text-sm">{{ $review->user->name }}</span>
                            <div class="flex gap-0.5 ml-auto">
                                @for($i = 1; $i <= 5; $i++)
                                    <svg class="w-3 h-3 {{ $i <= $review->rating ? 'text-yellow-400' : 'text-slate-200' }}" fill="currentColor" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                    </svg>
                                @endfor
                            </div>
                        </div>
                        @if($review->review)
                            <p class="text-sm text-slate-600 italic pl-9">"{{ $review->review }}"</p>
                        @endif
                    </div>
                    @empty
                    <p class="text-sm text-slate-500 italic pl-4 border-l-2 border-slate-200">Belum ada ulasan untuk event ini.</p>
                    @endforelse
                </div>
                @endforeach
            </div>
            @endif

            @if($events->isEmpty() && $pastEvents->isEmpty())
            <div class="text-center py-20">
                <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-10 h-10 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <p class="text-slate-500 font-bold text-lg">Belum ada event dari organisasi ini.</p>
            </div>
            @endif
        </div>
    </div>
</main>
@endsection
