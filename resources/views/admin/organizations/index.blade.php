@extends('layouts.admin')
@section('title', 'Kelola Organisasi - Admin')
@section('page_title', 'Kelola Organisasi')
@section('page_subtitle', 'Atur seluruh organisasi penyelenggara event.')

@section('content')
<div class="bg-white rounded-2xl border border-sky-100 shadow-sm overflow-hidden">
    <div class="px-8 py-5 bg-gradient-to-r from-sky-500 to-blue-900 flex justify-between items-center">
        <h3 class="font-black text-white text-lg">Daftar Organisasi</h3>
        <a href="{{ route('admin.organizations.create') }}" class="px-5 py-2.5 bg-white text-blue-900 rounded-xl font-bold text-sm hover:bg-sky-50 transition shadow-sm">
            + Tambah Organisasi
        </a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50 text-slate-500 uppercase text-[10px] font-black tracking-widest">
                    <th class="px-8 py-4">Nama</th>
                    <th class="px-8 py-4">Admin</th>
                    <th class="px-8 py-4">Event</th>
                    <th class="px-8 py-4">Status</th>
                    <th class="px-8 py-4">Dibuat</th>
                    <th class="px-8 py-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y border-t">
                @forelse($organizations as $org)
                <tr class="hover:bg-sky-50/50 transition">
                    <td class="px-8 py-5">
                        <p class="font-bold text-blue-900">{{ $org->name }}</p>
                        <p class="text-xs text-slate-500">{{ $org->slug }}</p>
                    </td>
                    <td class="px-8 py-5 font-medium text-slate-600">{{ $org->users_count }}</td>
                    <td class="px-8 py-5 font-medium text-slate-600">{{ $org->events_count }}</td>
                    <td class="px-8 py-5">
                        @if($org->is_active)
                            <span class="px-3 py-1 bg-green-100 text-green-700 rounded-lg text-xs font-bold uppercase">Aktif</span>
                        @else
                            <span class="px-3 py-1 bg-orange-100 text-orange-700 rounded-lg text-xs font-bold uppercase">Pending</span>
                        @endif
                    </td>
                    <td class="px-8 py-5 text-sm text-slate-500">{{ $org->created_at->format('d M Y') }}</td>
                    <td class="px-8 py-5 text-right">
                        <a href="{{ route('admin.organizations.edit', $org->id) }}" class="text-city-blue font-bold text-sm hover:underline">Edit</a>
                        <form action="{{ route('admin.organizations.destroy', $org->id) }}" method="POST" class="inline ml-3" onsubmit="return confirm('Hapus organisasi ini?')">
                            @csrf @method('DELETE')
                            <button class="text-rose-600 font-bold text-sm hover:underline">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-8 py-16 text-center text-slate-500">Belum ada organisasi terdaftar.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="px-8 py-5 border-t border-slate-100">
        {{ $organizations->links() }}
    </div>
</div>
@endsection
