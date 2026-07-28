@extends('layouts.admin')
@section('title', 'Laporan Transaksi - Admin')
@section('page_title', 'Laporan Transaksi')
@section('page_subtitle', 'Pantau arus kas dan penjualan tiket Anda.')

@section('content')
@php $user = Auth::user(); @endphp

{{-- Stats Cards (aggregated from full dataset) --}}
<div class="grid grid-cols-1 md:grid-cols-4 gap-5 mb-8">
    <div class="bg-white rounded-2xl border border-sky-100 shadow-sm p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-[10px] font-black uppercase tracking-widest text-sky-400">Total Transaksi</p>
                <h3 class="text-3xl font-black text-blue-900 mt-1">{{ $totalAll }}</h3>
            </div>
            <div class="w-12 h-12 bg-sky-50 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-sky-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                </svg>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-2xl border border-sky-100 shadow-sm p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-[10px] font-black uppercase tracking-widest text-sky-400">Total Pendapatan</p>
                <h3 class="text-3xl font-black text-blue-900 mt-1">Rp {{ number_format($revenueAll, 0, ',', '.') }}</h3>
            </div>
            <div class="w-12 h-12 bg-sky-50 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-sky-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-2xl border border-sky-100 shadow-sm p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-[10px] font-black uppercase tracking-widest text-sky-400">Sukses</p>
                <h3 class="text-3xl font-black text-blue-900 mt-1">{{ $successAll }}</h3>
            </div>
            <div class="w-12 h-12 bg-emerald-50 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-2xl border border-sky-100 shadow-sm p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-[10px] font-black uppercase tracking-widest text-sky-400">Pending</p>
                <h3 class="text-3xl font-black text-blue-900 mt-1">{{ $pendingAll }}</h3>
            </div>
            <div class="w-12 h-12 bg-amber-50 rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
            </div>
        </div>
    </div>
</div>

{{-- Search & Filter --}}
<form action="{{ route('admin.transactions.index') }}" method="GET">
<div class="bg-white rounded-2xl border border-sky-100 shadow-sm p-5 mb-6 flex flex-col sm:flex-row gap-4 items-center justify-between">
    <div class="flex gap-3 w-full sm:w-auto">
        <div class="relative flex-1 sm:flex-none">
            <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-sky-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
            </svg>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari pembeli, email, atau order ID..."
                class="w-full sm:w-72 pl-11 pr-4 py-3 bg-sky-50/50 border border-sky-100 rounded-xl text-sm font-medium text-blue-900 placeholder:text-sky-300 focus:outline-none focus:ring-2 focus:ring-sky-300 focus:border-sky-400 transition">
        </div>
        <select name="status" onchange="this.form.submit()" class="px-4 py-3 bg-sky-50/50 border border-sky-100 rounded-xl text-sm font-medium text-blue-900 focus:outline-none focus:ring-2 focus:ring-sky-300">
            <option value="">Semua Status</option>
            <option value="success" {{ request('status') === 'success' ? 'selected' : '' }}>Success</option>
            <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="failed" {{ request('status') === 'failed' ? 'selected' : '' }}>Failed</option>
        </select>
        <button type="submit" class="px-5 py-3 bg-sky-100 text-blue-900 rounded-xl font-bold text-sm hover:bg-sky-200 transition">Cari</button>
    </div>
    <a href="{{ route('admin.transactions.export', request()->query()) }}"
        class="w-full sm:w-auto px-6 py-3 bg-blue-900 text-white rounded-xl font-bold text-sm hover:bg-blue-800 transition shadow-sm flex items-center gap-2">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
        </svg>
        Export CSV
    </a>
</div>
</form>

{{-- Transactions Table --}}
<div class="bg-white rounded-2xl border border-sky-100 shadow-sm overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-gradient-to-r from-sky-500 to-blue-900">
                    <th class="px-8 py-5 text-white font-black uppercase text-[10px] tracking-widest">Order ID</th>
                    <th class="px-8 py-5 text-white font-black uppercase text-[10px] tracking-widest">Detail Pembeli</th>
                    <th class="px-8 py-5 text-white font-black uppercase text-[10px] tracking-widest">Event</th>
                    @if($user->isSuperAdmin())<th class="px-8 py-5 text-white font-black uppercase text-[10px] tracking-widest">Organisasi</th>@endif
                    <th class="px-8 py-5 text-white font-black uppercase text-[10px] tracking-widest">Tgl Transaksi</th>
                    <th class="px-8 py-5 text-white font-black uppercase text-[10px] tracking-widest">Status</th>
                    <th class="px-8 py-5 text-white font-black uppercase text-[10px] tracking-widest text-right">Total Tagihan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-sky-50">
                @forelse($transactions as $trx)
                <tr class="hover:bg-sky-50/50 transition-all duration-200 group">
                    <td class="px-8 py-5">
                        <span class="font-mono font-bold px-3 py-1.5 rounded-lg text-sm bg-sky-50 text-blue-900 group-hover:bg-sky-100 transition">
                            {{ $trx->order_id }}
                        </span>
                    </td>
                    <td class="px-8 py-5">
                        <p class="font-bold text-blue-900">{{ $trx->customer_name }}</p>
                        <p class="text-xs text-sky-400">{{ $trx->customer_email }}<br>{{ $trx->customer_phone }}</p>
                    </td>
                    <td class="px-8 py-5">
                        <span class="font-semibold text-blue-800">{{ $trx->event->title ?? '-' }}</span>
                    </td>
                    @if($user->isSuperAdmin())
                    <td class="px-8 py-5">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-blue-50 text-blue-800 text-xs font-bold rounded-full ring-1 ring-blue-100">
                            {{ $trx->event->organization->name ?? '-' }}
                        </span>
                    </td>
                    @endif
                    <td class="px-8 py-5 text-sm text-sky-400 font-medium">
                        {{ $trx->created_at->format('d M Y, H:i') }}
                    </td>
                    <td class="px-8 py-5">
                        @if($trx->status === 'settlement' || $trx->status === 'success')
                            <span class="inline-flex items-center gap-1.5 px-4 py-1.5 bg-emerald-50 text-emerald-700 rounded-full text-xs font-bold uppercase ring-1 ring-emerald-200">
                                <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full"></span>
                                Success
                            </span>
                        @elseif($trx->status === 'pending')
                            <span class="inline-flex items-center gap-1.5 px-4 py-1.5 bg-amber-50 text-amber-700 rounded-full text-xs font-bold uppercase ring-1 ring-amber-200">
                                <span class="w-1.5 h-1.5 bg-amber-500 rounded-full animate-pulse"></span>
                                Pending
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-4 py-1.5 bg-rose-50 text-rose-700 rounded-full text-xs font-bold uppercase ring-1 ring-rose-200">
                                <span class="w-1.5 h-1.5 bg-rose-500 rounded-full"></span>
                                {{ $trx->status }}
                            </span>
                        @endif
                    </td>
                    <td class="px-8 py-5 text-right">
                        <span class="font-black text-lg text-blue-900">Rp {{ number_format($trx->total_price, 0, ',', '.') }}</span>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="{{ $user->isSuperAdmin() ? 7 : 6 }}" class="px-8 py-16 text-center">
                        <div class="flex flex-col items-center gap-3">
                            <svg class="w-12 h-12 text-sky-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                            </svg>
                            <p class="text-sky-400 font-bold text-lg">Belum ada transaksi</p>
                            <p class="text-sky-300 text-sm">Transaksi akan muncul di sini setelah ada pemesanan tiket.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    <div class="px-8 py-5 bg-gradient-to-r from-sky-50 to-blue-50/50 border-t border-sky-100">
        <div class="flex items-center justify-between">
            <p class="text-sm text-sky-400 font-medium">
                Menampilkan {{ $transactions->firstItem() ?? 0 }} - {{ $transactions->lastItem() ?? 0 }} dari {{ $transactions->total() }} transaksi
            </p>
            <div class="flex gap-1">
                @if ($transactions->onFirstPage())
                    <span class="px-3 py-2 bg-white border border-sky-100 rounded-lg text-sky-300 text-sm font-bold cursor-not-allowed">&lsaquo;</span>
                @else
                    <a href="{{ $transactions->previousPageUrl() }}" class="px-3 py-2 bg-white border border-sky-100 rounded-lg text-blue-900 hover:bg-sky-50 text-sm font-bold transition">&lsaquo;</a>
                @endif
                @foreach ($transactions->getUrlRange(1, $transactions->lastPage()) as $page => $url)
                    <a href="{{ $url }}"
                        class="px-3 py-2 rounded-lg text-sm font-bold transition
                        {{ $page == $transactions->currentPage()
                            ? 'bg-blue-900 text-white shadow-sm'
                            : 'bg-white border border-sky-100 text-blue-900 hover:bg-sky-50' }}">
                        {{ $page }}
                    </a>
                @endforeach
                @if ($transactions->hasMorePages())
                    <a href="{{ $transactions->nextPageUrl() }}" class="px-3 py-2 bg-white border border-sky-100 rounded-lg text-blue-900 hover:bg-sky-50 text-sm font-bold transition">&rsaquo;</a>
                @else
                    <span class="px-3 py-2 bg-white border border-sky-100 rounded-lg text-sky-300 text-sm font-bold cursor-not-allowed">&rsaquo;</span>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
