@extends('layouts.admin')
@section('title', 'Tambah Organisasi - Admin')
@section('page_title', 'Tambah Organisasi')
@section('page_subtitle', 'Buat organisasi penyelenggara baru.')

@section('content')
<div class="max-w-2xl">
    <div class="bg-white rounded-2xl border border-sky-100 shadow-sm p-8">
        <form action="{{ route('admin.organizations.store') }}" method="POST" class="space-y-6">
            @csrf
            <div>
                <label class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-wide">Nama Organisasi</label>
                <input type="text" name="name" class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-city-blue outline-none transition font-medium" required value="{{ old('name') }}">
            </div>
            <div class="flex gap-4">
                <a href="{{ route('admin.organizations.index') }}" class="px-8 py-4 border-2 border-slate-200 rounded-2xl font-bold hover:bg-slate-50 transition">Batal</a>
                <button type="submit" class="px-8 py-4 bg-city-navy text-white rounded-2xl font-bold hover:bg-blue-800 transition">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection
