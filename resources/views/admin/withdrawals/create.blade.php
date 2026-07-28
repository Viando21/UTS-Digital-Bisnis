@extends('layouts.admin')
@section('title', 'Ajukan Pencairan Dana')
@section('page_title', 'Ajukan Pencairan Dana')
@section('page_subtitle', 'Saldo tersedia: Rp ' . number_format($availableBalance, 0, ',', '.'))

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-8">
        <div class="mb-8 p-4 bg-blue-50 rounded-2xl border border-blue-100">
            <p class="text-sm text-slate-600">
                <span class="font-bold">Saldo Tersedia:</span>
                <span class="text-city-blue font-black text-lg ml-2">Rp {{ number_format($availableBalance, 0, ',', '.') }}</span>
            </p>
            <p class="text-xs text-slate-500 mt-1">Minimum pencairan: Rp 10.000</p>
        </div>

        <form action="{{ route('admin.withdrawals.store') }}" method="POST">
            @csrf

            <div class="mb-6">
                <label class="block text-sm font-bold text-slate-600 mb-2">Jumlah Pencairan (Rp)</label>
                <input type="number" name="amount" id="amount" min="10000" max="{{ $availableBalance }}"
                    class="w-full border border-slate-200 rounded-xl px-5 py-3.5 text-lg font-black focus:ring-2 focus:ring-city-blue focus:border-transparent outline-none @error('amount') border-red-300 @enderror"
                    placeholder="Masukkan nominal" value="{{ old('amount') }}" required>
                @error('amount')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
                <p class="text-xs text-slate-500 mt-1">Maksimal: Rp {{ number_format($availableBalance, 0, ',', '.') }}</p>
            </div>

            <div class="mb-6">
                <label class="block text-sm font-bold text-slate-600 mb-2">Nama Bank</label>
                <input type="text" name="bank_name"
                    class="w-full border border-slate-200 rounded-xl px-5 py-3.5 focus:ring-2 focus:ring-city-blue focus:border-transparent outline-none @error('bank_name') border-red-300 @enderror"
                    placeholder="Contoh: BCA, Mandiri, BRI" value="{{ old('bank_name') }}" required>
                @error('bank_name')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label class="block text-sm font-bold text-slate-600 mb-2">Nomor Rekening</label>
                <input type="text" name="account_number"
                    class="w-full border border-slate-200 rounded-xl px-5 py-3.5 focus:ring-2 focus:ring-city-blue focus:border-transparent outline-none @error('account_number') border-red-300 @enderror"
                    placeholder="Nomor rekening" value="{{ old('account_number') }}" required>
                @error('account_number')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-8">
                <label class="block text-sm font-bold text-slate-600 mb-2">Atas Nama</label>
                <input type="text" name="account_name"
                    class="w-full border border-slate-200 rounded-xl px-5 py-3.5 focus:ring-2 focus:ring-city-blue focus:border-transparent outline-none @error('account_name') border-red-300 @enderror"
                    placeholder="Nama pemilik rekening" value="{{ old('account_name') }}" required>
                @error('account_name')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex gap-4">
                <a href="{{ route('admin.withdrawals.index') }}" class="px-6 py-3 bg-slate-100 text-slate-600 rounded-xl font-bold hover:bg-slate-200 transition text-sm">Batal</a>
                <button type="submit" class="px-8 py-3 bg-city-navy text-white rounded-xl font-bold hover:bg-blue-900 transition text-sm flex-1">
                    Ajukan Pencairan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
