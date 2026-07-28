@extends('layouts.admin')
@section('title', 'Edit Jabatan - Admin')
@section('page_title', 'Edit Jabatan')
@section('page_subtitle', 'Ubah nama jabatan.')

@section('content')
<div class="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-sm max-w-lg">
    <form action="{{ route('admin.jabatan.update', $jabatan->id) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-wide">Nama Jabatan</label>
            <input type="text" name="name" value="{{ old('name', $jabatan->name) }}" class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-city-blue outline-none transition font-medium" required>
            @error('name') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
        </div>

        <div class="pt-4 flex justify-end gap-4 border-t border-slate-100">
            <a href="{{ route('admin.jabatan.index') }}" class="px-6 py-4 text-slate-500 font-bold hover:text-slate-800 transition">Batal</a>
            <button type="submit" class="px-8 py-4 bg-city-navy text-white rounded-2xl font-bold shadow-lg shadow-blue-100 hover:bg-blue-800 transition">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection
