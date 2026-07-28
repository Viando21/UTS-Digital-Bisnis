@extends('layouts.admin')
@section('title', 'Edit Pengurus - Admin')
@section('page_title', 'Edit Pengurus')
@section('page_subtitle', 'Ubah data pengurus.')

@section('content')
<div class="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-sm max-w-lg">
    <form action="{{ route('admin.pengurus.update', $penguru->id) }}" method="POST" class="space-y-6">
        @csrf
        @method('PUT')

        <div>
            <label class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-wide">Nama Pengurus</label>
            <input type="text" name="name" value="{{ old('name', $penguru->name) }}" class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-city-blue outline-none transition font-medium" required>
            @error('name') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-wide">Jabatan</label>
            <select name="jabatan_id" class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-city-blue outline-none transition font-medium" required>
                <option value="">-- Pilih Jabatan --</option>
                @foreach($jabatans as $jabatan)
                    <option value="{{ $jabatan->id }}" {{ old('jabatan_id', $penguru->jabatan_id) == $jabatan->id ? 'selected' : '' }}>{{ $jabatan->name }}</option>
                @endforeach
            </select>
            @error('jabatan_id') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-wide">Deskripsi (Opsional)</label>
            <textarea name="description" rows="3" class="w-full px-5 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-city-blue outline-none transition font-medium" placeholder="Deskripsi singkat tentang pengurus">{{ old('description', $penguru->description) }}</textarea>
            @error('description') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block text-sm font-bold text-slate-700 mb-2 uppercase tracking-wide">Gaji</label>
            <div class="relative">
                <span class="absolute left-5 top-1/2 -translate-y-1/2 text-slate-500 font-bold text-lg">Rp</span>
                <input type="text" id="salary_display" value="{{ old('salary') ? number_format(old('salary'), 0, ',', '.') : number_format($penguru->salary, 0, ',', '.') }}"
                    class="w-full pl-14 pr-5 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl focus:ring-4 focus:ring-blue-500/10 focus:border-city-blue outline-none transition font-medium"
                    placeholder="0" onkeyup="formatRupiah(this)" oninput="syncSalary()">
                <input type="hidden" name="salary" id="salary_value" value="{{ old('salary', $penguru->salary ?? 0) }}">
            </div>
            @error('salary') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
        </div>

        <div class="pt-4 flex justify-end gap-4 border-t border-slate-100">
            <a href="{{ route('admin.pengurus.index') }}" class="px-6 py-4 text-slate-500 font-bold hover:text-slate-800 transition">Batal</a>
            <button type="submit" class="px-8 py-4 bg-city-navy text-white rounded-2xl font-bold shadow-lg shadow-blue-100 hover:bg-blue-800 transition">Simpan Perubahan</button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
function formatRupiah(el) {
    let val = el.value.replace(/[^0-9]/g, '');
    if (val) {
        el.value = new Intl.NumberFormat('id-ID').format(val);
    }
}

function syncSalary() {
    let raw = document.getElementById('salary_display').value.replace(/[^0-9]/g, '');
    document.getElementById('salary_value').value = raw || '0';
}

syncSalary();
</script>
@endpush
