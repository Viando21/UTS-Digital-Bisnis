@extends('layouts.app')
@section('title', 'Offline')
@section('content')
<main class="max-w-lg mx-auto px-6 py-32 text-center">
    <div class="w-20 h-20 bg-slate-100 rounded-full flex items-center justify-center mx-auto mb-6">
        <svg class="w-10 h-10 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636a9 9 0 010 12.728m-2.829-2.829a5 5 0 000-7.07m-4.243 4.243a1 1 0 010-1.414"></path>
        </svg>
    </div>
    <h1 class="text-3xl font-black mb-4">Koneksi Terputus</h1>
    <p class="text-slate-500 leading-relaxed mb-8">Anda sedang offline. Silakan periksa koneksi internet Anda dan coba lagi.</p>
    <button onclick="window.location.reload()" class="inline-block px-8 py-4 bg-city-navy text-white rounded-xl font-bold hover:bg-blue-800 transition">
        Coba Lagi
    </button>
</main>
@endsection
