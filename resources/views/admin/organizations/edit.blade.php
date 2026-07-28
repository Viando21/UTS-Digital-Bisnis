@extends('layouts.admin')
@section('title', 'Edit Organisasi - Admin')
@section('page_title', 'Edit Organisasi')
@section('page_subtitle', 'Perbarui data organisasi penyelenggara.')

@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-2xl border border-sky-100 shadow-sm p-8">
        <form action="{{ route('admin.organizations.update', $organization->id) }}" method="POST" class="space-y-6">
            @csrf @method('PUT')
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-wide">Nama Organisasi</label>
                <input type="text" name="name" class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-city-blue outline-none transition font-medium" required value="{{ old('name', $organization->name) }}">
            </div>
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-wide">Deskripsi</label>
                <textarea name="description" rows="3" class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-city-blue outline-none transition font-medium">{{ old('description', $organization->description) }}</textarea>
            </div>
            <div class="border-t pt-6">
                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="checkbox" name="is_active" value="1" {{ $organization->is_active ? 'checked' : '' }} class="w-5 h-5 rounded border-slate-300 text-city-navy focus:ring-city-blue">
                    <div>
                        <span class="font-bold text-slate-700">Aktif</span>
                        <p class="text-xs text-slate-500">Nonaktifkan untuk menahan akses organizer ke dashboard</p>
                    </div>
                </label>
            </div>
            <div class="flex gap-4 pt-4">
                <a href="{{ route('admin.organizations.index') }}" class="px-8 py-4 border-2 border-slate-200 rounded-2xl font-bold hover:bg-slate-50 transition">Batal</a>
                <button type="submit" class="px-8 py-4 bg-city-navy text-white rounded-2xl font-bold hover:bg-blue-800 transition">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
