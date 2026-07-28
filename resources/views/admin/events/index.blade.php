@extends('layouts.admin')
@section('title', 'Kelola Event - Admin')
@section('page_title', 'Kelola Event')
@section('page_subtitle', 'Buat dan atur acara seru Anda di sini.')

@section('content')
@php $user = Auth::user(); @endphp

<div class="mb-5 flex items-center justify-between gap-4">
    <div class="flex-1"></div>
    <a href="{{ route('admin.events.create') }}"
        class="inline-flex items-center gap-2 shrink-0 px-6 py-3 bg-blue-900 text-white rounded-xl font-bold hover:bg-blue-800 active:scale-95 transition shadow-sm">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
        </svg>
        Tambah Event Baru
    </a>
</div>

<div class="bg-white rounded-2xl border border-sky-100 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gradient-to-r from-sky-500 to-blue-900">
                    <th class="px-8 py-5 text-white font-black uppercase text-[10px] tracking-widest w-16">No</th>
                    <th class="px-8 py-5 text-white font-black uppercase text-[10px] tracking-widest">Poster</th>
                    <th class="px-8 py-5 text-white font-black uppercase text-[10px] tracking-widest">Event</th>
                    @if($user->isSuperAdmin())<th class="px-8 py-5 text-white font-black uppercase text-[10px] tracking-widest">Organisasi</th>@endif
                    <th class="px-8 py-5 text-white font-black uppercase text-[10px] tracking-widest">Harga / Stok</th>
                    <th class="px-8 py-5 text-white font-black uppercase text-[10px] tracking-widest">Status</th>
                    <th class="px-8 py-5 text-white font-black uppercase text-[10px] tracking-widest">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-sky-50">
                @forelse($events as $index => $event)
                <tr class="hover:bg-sky-50/50 transition-all duration-200 group">
                    <td class="px-8 py-5 font-bold text-sky-300">{{ $events->firstItem() + $index }}</td>
                    <td class="px-8 py-5">
                        <img src="{{ ($event->poster_path && Storage::disk('public')->exists($event->poster_path))
                            ? asset('storage/' . $event->poster_path)
                            : 'https://placehold.co/80x100/sky/e0f2fe?text=No+Img' }}"
                            class="w-16 h-20 rounded-xl object-cover shadow-sm ring-1 ring-sky-100">
                    </td>
                    <td class="px-8 py-5">
                        <p class="font-black text-blue-900">{{ $event->title }}</p>
                        <p class="text-xs text-sky-400 font-medium mt-0.5">
                            <span class="inline-flex items-center gap-1">
                                <span class="w-1.5 h-1.5 bg-sky-400 rounded-full"></span>
                                {{ $event->category->name ?? '-' }}
                            </span>
                            <span class="mx-2">&bull;</span>
                            {{ \Carbon\Carbon::parse($event->date)->format('d M Y, H:i') }}
                        </p>
                    </td>
                    @if($user->isSuperAdmin())
                    <td class="px-8 py-5">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-blue-50 text-blue-800 text-xs font-bold rounded-full ring-1 ring-blue-100">
                            {{ $event->organization->name ?? '-' }}
                        </span>
                    </td>
                    @endif
                    <td class="px-8 py-5">
                        <p class="font-bold text-blue-900">Rp {{ number_format($event->price, 0, ',', '.') }}</p>
                        <p class="text-xs text-sky-400 font-medium mt-0.5">Stok: <span class="font-bold text-blue-800">{{ $event->stock }}</span></p>
                    </td>
                    <td class="px-8 py-5">
                        @if($event->is_approved)
                            <span class="inline-flex items-center gap-1 px-3 py-1 bg-green-100 text-green-700 rounded-lg text-xs font-bold uppercase">
                                <span class="w-1.5 h-1.5 bg-green-500 rounded-full"></span>
                                Disetujui
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 px-3 py-1 bg-orange-100 text-orange-700 rounded-lg text-xs font-bold uppercase">
                                <span class="w-1.5 h-1.5 bg-orange-500 rounded-full"></span>
                                Menunggu
                            </span>
                        @endif
                    </td>
                    <td class="px-8 py-5">
                        <div class="flex gap-2">
                            <a href="{{ route('admin.events.edit', $event->id) }}"
                                class="p-2.5 bg-sky-50 text-sky-600 rounded-xl hover:bg-blue-900 hover:text-white transition-all duration-200">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 00-2 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                </svg>
                            </a>

                            @if($user->isSuperAdmin() && !$event->is_approved)
                            <form action="{{ route('admin.events.approve', $event->id) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit"
                                    class="p-2.5 bg-emerald-50 text-emerald-600 rounded-xl hover:bg-emerald-600 hover:text-white transition-all duration-200"
                                    title="Setujui Event">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                    </svg>
                                </button>
                            </form>
                            @endif

                            <form action="{{ route('admin.events.destroy', $event->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus acara ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="p-2.5 bg-rose-50 text-rose-600 rounded-xl hover:bg-rose-600 hover:text-white transition-all duration-200">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-8 py-16 text-center">
                        <div class="flex flex-col items-center gap-3">
                            <svg class="w-12 h-12 text-sky-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            <p class="text-sky-400 font-bold text-lg">Belum ada acara</p>
                            <p class="text-sky-300 text-sm">Tambahkan event baru untuk mulai menjual tiket.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="px-8 py-5 bg-gradient-to-r from-sky-50 to-blue-50/50 border-t border-sky-100 flex items-center justify-between">
        <p class="text-sm text-sky-400 font-medium">
            Menampilkan {{ $events->firstItem() ?? 0 }} - {{ $events->lastItem() ?? 0 }} dari {{ $events->total() }} event
        </p>
        <div class="flex gap-1">
            @if ($events->onFirstPage())
                <span class="px-3 py-2 bg-white border border-sky-100 rounded-lg text-sky-300 text-sm font-bold cursor-not-allowed">&lsaquo;</span>
            @else
                <a href="{{ $events->previousPageUrl() }}" class="px-3 py-2 bg-white border border-sky-100 rounded-lg text-blue-900 hover:bg-sky-50 text-sm font-bold transition">&lsaquo;</a>
            @endif
            @foreach ($events->getUrlRange(1, $events->lastPage()) as $page => $url)
                <a href="{{ $url }}"
                    class="px-3 py-2 rounded-lg text-sm font-bold transition
                    {{ $page == $events->currentPage()
                        ? 'bg-blue-900 text-white shadow-sm'
                        : 'bg-white border border-sky-100 text-blue-900 hover:bg-sky-50' }}">
                    {{ $page }}
                </a>
            @endforeach
            @if ($events->hasMorePages())
                <a href="{{ $events->nextPageUrl() }}" class="px-3 py-2 bg-white border border-sky-100 rounded-lg text-blue-900 hover:bg-sky-50 text-sm font-bold transition">&rsaquo;</a>
            @else
                <span class="px-3 py-2 bg-white border border-sky-100 rounded-lg text-sky-300 text-sm font-bold cursor-not-allowed">&rsaquo;</span>
            @endif
        </div>
    </div>
</div>
@endsection
