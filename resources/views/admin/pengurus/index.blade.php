@extends('layouts.admin')
@section('title', 'Kelola Pengurus - Admin')
@section('page_title', 'Kelola Pengurus')
@section('page_subtitle', 'Atur daftar pengurus organisasi.')

@section('content')
<div class="mb-5 flex items-center justify-between gap-4">
    <form action="{{ route('admin.pengurus.index') }}" method="GET" class="flex-1 max-w-md">
        <div class="relative">
            <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-sky-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
            </svg>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari pengurus..."
                class="w-full pl-11 pr-5 py-3 bg-sky-50/50 border border-sky-100 rounded-xl text-sm font-medium text-blue-900 placeholder:text-sky-300 focus:outline-none focus:ring-2 focus:ring-sky-300 focus:border-sky-400 transition">
        </div>
    </form>
    <a href="{{ route('admin.pengurus.create') }}"
        class="inline-flex items-center gap-2 shrink-0 px-6 py-3 bg-blue-900 text-white rounded-xl font-bold hover:bg-blue-800 active:scale-95 transition shadow-sm">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
        </svg>
        Tambah Pengurus Baru
    </a>
</div>

<div class="bg-white rounded-2xl border border-sky-100 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gradient-to-r from-sky-500 to-blue-900">
                    <th class="px-8 py-5 text-white font-black uppercase text-[10px] tracking-widest w-16">No</th>
                    <th class="px-8 py-5 text-white font-black uppercase text-[10px] tracking-widest">Nama</th>
                    @if(Auth::user()->isSuperAdmin())<th class="px-8 py-5 text-white font-black uppercase text-[10px] tracking-widest">Organisasi</th>@endif
                    <th class="px-8 py-5 text-white font-black uppercase text-[10px] tracking-widest">Jabatan</th>
                    <th class="px-8 py-5 text-white font-black uppercase text-[10px] tracking-widest">Deskripsi</th>
                    <th class="px-8 py-5 text-white font-black uppercase text-[10px] tracking-widest">Gaji</th>
                    <th class="px-8 py-5 text-white font-black uppercase text-[10px] tracking-widest">Dibuat Oleh</th>
                    <th class="px-8 py-5 text-white font-black uppercase text-[10px] tracking-widest">Tanggal</th>
                    <th class="px-8 py-5 text-white font-black uppercase text-[10px] tracking-widest">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-sky-50">
                @forelse($penguruses as $index => $pengurus)
                <tr class="hover:bg-sky-50/50 transition-all duration-200 group">
                    <td class="px-8 py-5 font-bold text-sky-300">{{ $penguruses->firstItem() + $index }}</td>
                    <td class="px-8 py-5">
                        <p class="font-black text-blue-900">{{ $pengurus->name }}</p>
                    </td>
                    @if(Auth::user()->isSuperAdmin())
                    <td class="px-8 py-5">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-blue-50 text-blue-800 text-xs font-bold rounded-full ring-1 ring-blue-100">
                            {{ $pengurus->organization->name ?? '-' }}
                        </span>
                    </td>
                    @endif
                    <td class="px-8 py-5">
                        <span class="inline-flex items-center gap-1.5 px-4 py-1.5 bg-sky-50 text-blue-900 text-xs font-bold rounded-full ring-1 ring-sky-100">
                            {{ $pengurus->jabatan->name ?? '-' }}
                        </span>
                    </td>
                    <td class="px-8 py-5 text-sm font-medium text-sky-400">{{ $pengurus->description ?? '-' }}</td>
                    <td class="px-8 py-5 text-sm font-black text-blue-900">Rp {{ number_format($pengurus->salary, 0, ',', '.') }}</td>
                    <td class="px-8 py-5 text-sm font-medium text-sky-400">{{ $pengurus->created_by ?? '-' }}</td>
                    <td class="px-8 py-5 text-sm font-medium text-sky-400">{{ $pengurus->created_at->format('d M Y') }}</td>
                    <td class="px-8 py-5">
                        <div class="flex gap-2">
                            <a href="{{ route('admin.pengurus.edit', $pengurus->id) }}"
                                class="p-2.5 bg-sky-50 text-sky-600 rounded-xl hover:bg-blue-900 hover:text-white transition-all duration-200">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 00-2 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                </svg>
                            </a>
                            <form action="{{ route('admin.pengurus.destroy', $pengurus->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus pengurus ini?');">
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
                    <td colspan="{{ Auth::user()->isSuperAdmin() ? 9 : 8 }}" class="px-8 py-16 text-center">
                        <div class="flex flex-col items-center gap-3">
                            <svg class="w-12 h-12 text-sky-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            <p class="text-sky-400 font-bold text-lg">Belum ada pengurus</p>
                            <p class="text-sky-300 text-sm">Tambahkan pengurus untuk mengelola organisasi.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="px-8 py-5 bg-gradient-to-r from-sky-50 to-blue-50/50 border-t border-sky-100 flex items-center justify-between">
        <p class="text-sm text-sky-400 font-medium">
            Menampilkan {{ $penguruses->firstItem() ?? 0 }} - {{ $penguruses->lastItem() ?? 0 }} dari {{ $penguruses->total() }} pengurus
        </p>
        <div class="flex gap-1">
            @if ($penguruses->onFirstPage())
                <span class="px-3 py-2 bg-white border border-sky-100 rounded-lg text-sky-300 text-sm font-bold cursor-not-allowed">&lsaquo;</span>
            @else
                <a href="{{ $penguruses->previousPageUrl() }}" class="px-3 py-2 bg-white border border-sky-100 rounded-lg text-blue-900 hover:bg-sky-50 text-sm font-bold transition">&lsaquo;</a>
            @endif
            @foreach ($penguruses->getUrlRange(1, $penguruses->lastPage()) as $page => $url)
                <a href="{{ $url }}"
                    class="px-3 py-2 rounded-lg text-sm font-bold transition
                    {{ $page == $penguruses->currentPage()
                        ? 'bg-blue-900 text-white shadow-sm'
                        : 'bg-white border border-sky-100 text-blue-900 hover:bg-sky-50' }}">
                    {{ $page }}
                </a>
            @endforeach
            @if ($penguruses->hasMorePages())
                <a href="{{ $penguruses->nextPageUrl() }}" class="px-3 py-2 bg-white border border-sky-100 rounded-lg text-blue-900 hover:bg-sky-50 text-sm font-bold transition">&rsaquo;</a>
            @else
                <span class="px-3 py-2 bg-white border border-sky-100 rounded-lg text-sky-300 text-sm font-bold cursor-not-allowed">&rsaquo;</span>
            @endif
        </div>
    </div>
</div>
@endsection
