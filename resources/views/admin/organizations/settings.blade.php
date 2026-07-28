@extends('layouts.admin')
@section('title', 'Pengaturan Organisasi')
@section('page_title', 'Pengaturan Organisasi')
@section('page_subtitle', 'Kelola profil dan logo organisasi Anda.')

@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-2xl border border-slate-100 shadow-sm p-8">
        <form action="{{ route('admin.organization.settings') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div class="flex items-center gap-6 mb-8 pb-6 border-b">
                <div class="w-20 h-20 rounded-2xl bg-slate-100 overflow-hidden shrink-0 ring-2 ring-slate-200">
                    @if($organization->image_url)
                        <img src="{{ $organization->image_url }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center text-slate-500 text-2xl font-black">
                            {{ strtoupper(substr($organization->name, 0, 2)) }}
                        </div>
                    @endif
                </div>
                <div>
                    <p class="font-black text-lg">{{ $organization->name }}</p>
                    <p class="text-sm text-slate-500">{{ $organization->description ?? 'Belum ada deskripsi' }}</p>
                </div>
            </div>

            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-wide">Nama Organisasi</label>
                <input type="text" name="name" value="{{ old('name', $organization->name) }}"
                    class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-city-blue outline-none transition font-medium" required>
                @error('name') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-wide">Deskripsi</label>
                <textarea name="description" rows="4"
                    class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-city-blue outline-none transition font-medium">{{ old('description', $organization->description) }}</textarea>
                @error('description') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-wide">Logo Organisasi</label>
                <input type="file" name="logo" accept="image/*"
                    class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-city-blue outline-none transition font-medium">
                @if($organization->logo_url)
                    <p class="text-sm text-slate-500 mt-2">Logo saat ini: <a href="{{ asset('storage/' . $organization->logo_url) }}" target="_blank" class="text-city-blue hover:underline">Lihat</a></p>
                @endif
                @error('logo') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
            </div>

            <div class="pt-4 border-t flex justify-end gap-4">
                <a href="{{ route('admin.dashboard') }}" class="px-8 py-4 border-2 border-slate-200 rounded-2xl font-bold hover:bg-slate-50 transition">Kembali</a>
                <button type="submit" class="px-8 py-4 bg-city-navy text-white rounded-2xl font-bold shadow-lg shadow-blue-100 hover:bg-blue-800 transition">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection
