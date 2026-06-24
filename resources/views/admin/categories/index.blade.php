@extends('layouts.admin')
@section('title', 'Kelola Kategori - Admin')
@section('page_title', 'Kelola Kategori')
@section('page_subtitle', 'Atur kategori untuk pengelompokan acara.')

@section('content')
<div class="mb-5 flex items-center justify-between gap-4">
    <form action="{{ route('admin.categories.index') }}" method="GET" class="flex-1 max-w-md">
        <div class="relative">
            <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-sky-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
            </svg>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kategori..."
                class="w-full pl-11 pr-5 py-3 bg-sky-50/50 border border-sky-100 rounded-xl text-sm font-medium text-blue-900 placeholder:text-sky-300 focus:outline-none focus:ring-2 focus:ring-sky-300 focus:border-sky-400 transition">
        </div>
    </form>
    <a href="{{ route('admin.categories.create') }}"
        class="inline-flex items-center gap-2 shrink-0 px-6 py-3 bg-blue-900 text-white rounded-xl font-bold hover:bg-blue-800 active:scale-95 transition shadow-sm">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
        </svg>
        Tambah Kategori Baru
    </a>
</div>

<div class="bg-white rounded-2xl border border-sky-100 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gradient-to-r from-sky-500 to-blue-900">
                    <th class="px-8 py-5 text-white font-black uppercase text-[10px] tracking-widest w-16">No</th>
                    <th class="px-8 py-5 text-white font-black uppercase text-[10px] tracking-widest">Nama Kategori</th>
                    <th class="px-8 py-5 text-white font-black uppercase text-[10px] tracking-widest">Slug</th>
                    <th class="px-8 py-5 text-white font-black uppercase text-[10px] tracking-widest">Jumlah Event</th>
                    <th class="px-8 py-5 text-white font-black uppercase text-[10px] tracking-widest">Dibuat</th>
                    <th class="px-8 py-5 text-white font-black uppercase text-[10px] tracking-widest">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-sky-50">
                @forelse($categories as $index => $category)
                <tr class="hover:bg-sky-50/50 transition-all duration-200 group">
                    <td class="px-8 py-5 font-bold text-sky-300">{{ $categories->firstItem() + $index }}</td>
                    <td class="px-8 py-5">
                        <p class="font-black text-blue-900">{{ $category->name }}</p>
                    </td>
                    <td class="px-8 py-5">
                        <span class="text-sm font-medium text-sky-400">{{ $category->slug }}</span>
                    </td>
                    <td class="px-8 py-5">
                        <span class="inline-flex items-center gap-1.5 px-4 py-1.5 bg-sky-50 text-blue-900 text-xs font-bold rounded-full ring-1 ring-sky-100">
                            <svg class="w-3.5 h-3.5 text-sky-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                            {{ $category->events_count }}
                        </span>
                    </td>
                    <td class="px-8 py-5 text-sm font-medium text-sky-400">
                        {{ $category->created_at->format('d M Y') }}
                    </td>
                    <td class="px-8 py-5">
                        <div class="flex gap-2">
                            <a href="{{ route('admin.categories.edit', $category->id) }}"
                                class="p-2.5 bg-sky-50 text-sky-600 rounded-xl hover:bg-blue-900 hover:text-white transition-all duration-200">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 00-2 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                </svg>
                            </a>

                            <form action="{{ route('admin.categories.destroy', $category->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus kategori ini? Event dengan kategori ini juga akan ikut terhapus.');">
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
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                            </svg>
                            <p class="text-sky-400 font-bold text-lg">Belum ada kategori</p>
                            <p class="text-sky-300 text-sm">Buat kategori baru untuk mengelompokkan event Anda.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="px-8 py-5 bg-gradient-to-r from-sky-50 to-blue-50/50 border-t border-sky-100 flex items-center justify-between">
        <p class="text-sm text-sky-400 font-medium">
            Menampilkan {{ $categories->firstItem() ?? 0 }} - {{ $categories->lastItem() ?? 0 }} dari {{ $categories->total() }} kategori
        </p>
        <div class="flex gap-1">
            @if ($categories->onFirstPage())
                <span class="px-3 py-2 bg-white border border-sky-100 rounded-lg text-sky-300 text-sm font-bold cursor-not-allowed">&lsaquo;</span>
            @else
                <a href="{{ $categories->previousPageUrl() }}" class="px-3 py-2 bg-white border border-sky-100 rounded-lg text-blue-900 hover:bg-sky-50 text-sm font-bold transition">&lsaquo;</a>
            @endif
            @foreach ($categories->getUrlRange(1, $categories->lastPage()) as $page => $url)
                <a href="{{ $url }}"
                    class="px-3 py-2 rounded-lg text-sm font-bold transition
                    {{ $page == $categories->currentPage()
                        ? 'bg-blue-900 text-white shadow-sm'
                        : 'bg-white border border-sky-100 text-blue-900 hover:bg-sky-50' }}">
                    {{ $page }}
                </a>
            @endforeach
            @if ($categories->hasMorePages())
                <a href="{{ $categories->nextPageUrl() }}" class="px-3 py-2 bg-white border border-sky-100 rounded-lg text-blue-900 hover:bg-sky-50 text-sm font-bold transition">&rsaquo;</a>
            @else
                <span class="px-3 py-2 bg-white border border-sky-100 rounded-lg text-sky-300 text-sm font-bold cursor-not-allowed">&rsaquo;</span>
            @endif
        </div>
    </div>
</div>
@endsection
