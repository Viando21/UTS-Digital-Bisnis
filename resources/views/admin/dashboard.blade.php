@extends('layouts.admin')
@section('title', 'Admin Dashboard')
@section('page_title', 'Dashboard Ringkasan')
@section('page_subtitle', Auth::user()->isSuperAdmin() ? 'Overview semua organisasi' : 'Overview organisasi Anda')

@section('content')

@if(Auth::user()->isSuperAdmin())

{{-- SuperAdmin Stats --}}
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6 mb-10">
    <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm">
        <div class="w-12 h-12 bg-blue-50 text-city-blue rounded-2xl flex items-center justify-center mb-4">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        </div>
        <p class="text-slate-500 text-sm font-bold uppercase mb-1">Total Pendapatan</p>
        <h3 class="text-2xl font-black">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h3>
    </div>
    <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm">
        <div class="w-12 h-12 bg-green-50 text-green-600 rounded-2xl flex items-center justify-center mb-4">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"></path></svg>
        </div>
        <p class="text-slate-500 text-sm font-bold uppercase mb-1">Tiket Terjual</p>
        <h3 class="text-2xl font-black">{{ number_format($ticketsSold, 0, ',', '.') }}</h3>
    </div>
    <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm">
        <div class="w-12 h-12 bg-orange-50 text-orange-600 rounded-2xl flex items-center justify-center mb-4">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        </div>
        <p class="text-slate-500 text-sm font-bold uppercase mb-1">Total Organisasi</p>
        <h3 class="text-2xl font-black">{{ $totalOrganizations }}</h3>
    </div>
    <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm">
        <div class="w-12 h-12 bg-rose-50 text-rose-600 rounded-2xl flex items-center justify-center mb-4">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        </div>
        <p class="text-slate-500 text-sm font-bold uppercase mb-1">Menunggu Persetujuan</p>
        <h3 class="text-2xl font-black">{{ $pendingApprovalEvents + $pendingOrganizations }}</h3>
        <p class="text-xs text-slate-500 mt-1">{{ $pendingApprovalEvents }} event, {{ $pendingOrganizations }} organisasi</p>
    </div>
    <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm">
        <div class="w-12 h-12 bg-purple-50 text-purple-600 rounded-2xl flex items-center justify-center mb-4">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
        </div>
        <p class="text-slate-500 text-sm font-bold uppercase mb-1">Pencairan Pending</p>
        <h3 class="text-2xl font-black">{{ $pendingWithdrawalsCount }}</h3>
    </div>
</div>

{{-- Pending Approvals --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-10">
    @if($eventsPendingList->count())
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="p-6 border-b flex justify-between items-center">
            <h3 class="font-black text-lg">Event Perlu Disetujui</h3>
            <a href="{{ route('admin.events.index') }}" class="text-city-blue font-bold text-sm hover:underline">Lihat Semua</a>
        </div>
        <div class="divide-y">
            @foreach($eventsPendingList as $event)
            <div class="p-5 flex items-center justify-between">
                <div>
                    <p class="font-bold text-sm">{{ $event->title }}</p>
                    <p class="text-xs text-slate-500">{{ $event->organization->name ?? '-' }} &middot; {{ $event->date->format('d M Y') }}</p>
                </div>
                <form action="{{ route('admin.events.approve', $event) }}" method="POST">
                    @csrf
                    <button type="submit" class="px-4 py-2 bg-green-500 text-white rounded-xl text-xs font-bold hover:bg-green-600 transition">Setujui</button>
                </form>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    @if($orgsPendingList->count())
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="p-6 border-b flex justify-between items-center">
            <h3 class="font-black text-lg">Organisasi Baru</h3>
            <a href="{{ route('admin.organizations.index') }}" class="text-city-blue font-bold text-sm hover:underline">Lihat Semua</a>
        </div>
        <div class="divide-y">
            @foreach($orgsPendingList as $org)
            <div class="p-5 flex items-center justify-between">
                <div>
                    <p class="font-bold text-sm">{{ $org->name }}</p>
                    <p class="text-xs text-slate-500">{{ $org->email ?? '-' }} &middot; {{ $org->created_at->diffForHumans() }}</p>
                </div>
                <a href="{{ route('admin.organizations.edit', $org) }}" class="px-4 py-2 bg-city-blue text-white rounded-xl text-xs font-bold hover:bg-blue-600 transition">Aktifkan</a>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>

{{-- Daily/Weekly Charts --}}
<div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-6 mb-10" x-data="{ chartTab: 'daily' }">
    <h3 class="font-black text-lg mb-6">Grafik Pendapatan</h3>
    <div class="flex gap-2 mb-6">
        <button @click="chartTab = 'daily'" :class="chartTab === 'daily' ? 'bg-city-navy text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'" class="px-5 py-2 rounded-xl text-sm font-bold transition">Harian</button>
        <button @click="chartTab = 'weekly'" :class="chartTab === 'weekly' ? 'bg-city-navy text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'" class="px-5 py-2 rounded-xl text-sm font-bold transition">Mingguan</button>
    </div>

    <div x-show="chartTab === 'daily'" x-cloak>
        @if($dailyRevenue->count())
            @php $maxDaily = $dailyRevenue->max('revenue'); @endphp
            <div class="space-y-2">
                @foreach($dailyRevenue->sortByDesc('date')->take(14) as $item)
                <div>
                    <div class="flex justify-between text-sm mb-0.5">
                        <span class="font-medium text-slate-600">{{ \Carbon\Carbon::parse($item->date)->format('d M') }}</span>
                        <span class="text-city-blue font-bold">Rp {{ number_format($item->revenue, 0, ',', '.') }}</span>
                    </div>
                    <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden">
                        <div class="bg-gradient-to-r from-city-blue to-blue-700 h-2 rounded-full transition-all" style="width: {{ $maxDaily > 0 ? ($item->revenue / $maxDaily) * 100 : 0 }}%"></div>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <p class="text-slate-500 text-sm">Belum ada data penjualan harian</p>
        @endif
    </div>

    <div x-show="chartTab === 'weekly'" x-cloak>
        @if($weeklyRevenue->count())
            @php $maxWeekly = $weeklyRevenue->max('revenue'); @endphp
            <div class="space-y-2">
                @foreach($weeklyRevenue->sortByDesc('week') as $item)
                <div>
                    <div class="flex justify-between text-sm mb-0.5">
                        <span class="font-medium text-slate-600">Minggu {{ $item->week }}</span>
                        <span class="text-city-blue font-bold">Rp {{ number_format($item->revenue, 0, ',', '.') }}</span>
                    </div>
                    <div class="w-full bg-slate-100 rounded-full h-2 overflow-hidden">
                        <div class="bg-gradient-to-r from-city-blue to-blue-700 h-2 rounded-full transition-all" style="width: {{ $maxWeekly > 0 ? ($item->revenue / $maxWeekly) * 100 : 0 }}%"></div>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <p class="text-slate-500 text-sm">Belum ada data penjualan mingguan</p>
        @endif
    </div>
</div>

{{-- Pending Withdrawals --}}
@if($pendingWithdrawals->count())
<div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden mb-10">
    <div class="p-6 border-b flex justify-between items-center">
        <h3 class="font-black text-lg">Pencairan Dana Perlu Disetujui</h3>
        <a href="{{ route('admin.withdrawals.index') }}" class="text-city-blue font-bold text-sm hover:underline">Lihat Semua</a>
    </div>
    <div class="divide-y">
        @foreach($pendingWithdrawals as $wd)
        <div class="p-5 flex items-center justify-between">
            <div>
                <p class="font-bold text-sm">{{ $wd->organization->name ?? '-' }}</p>
                <p class="text-xs text-slate-500">Rp {{ number_format($wd->amount, 0, ',', '.') }} &middot; {{ $wd->bank_name }} a.n. {{ $wd->account_name }}</p>
            </div>
            <div class="flex gap-2">
                <form action="{{ route('admin.withdrawals.approve', $wd) }}" method="POST">
                    @csrf
                    <button type="submit" class="px-4 py-2 bg-green-500 text-white rounded-xl text-xs font-bold hover:bg-green-600 transition">Setujui</button>
                </form>
                <form action="{{ route('admin.withdrawals.reject', $wd) }}" method="POST">
                    @csrf
                    <button type="submit" class="px-4 py-2 bg-rose-500 text-white rounded-xl text-xs font-bold hover:bg-rose-600 transition">Tolak</button>
                </form>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endif

{{-- SuperAdmin Recent Transactions --}}
<div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
    <div class="p-8 border-b flex justify-between items-center">
        <h3 class="font-black text-xl">Transaksi Terakhir</h3>
        <a href="{{ route('admin.transactions.index') }}" class="text-city-blue font-bold hover:underline">Lihat Semua</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead class="bg-slate-50 text-slate-500 uppercase text-[10px] font-black tracking-widest">
                <tr>
                    <th class="px-8 py-4">Tgl Transaksi</th>
                    <th class="px-8 py-4">Pembeli</th>
                    <th class="px-8 py-4">Event</th>
                    <th class="px-8 py-4">Organisasi</th>
                    <th class="px-8 py-4">Status</th>
                    <th class="px-8 py-4 text-right">Total</th>
                </tr>
            </thead>
            <tbody class="divide-y border-t">
                @forelse($recentTransactions as $trx)
                <tr class="hover:bg-slate-50 transition">
                    <td class="px-8 py-6 text-sm text-slate-600 max-w-xs break-all">{{ $trx->created_at->format('d M y - H:i') }}<br><span class="text-xs text-slate-500">{{ $trx->order_id }}</span></td>
                    <td class="px-8 py-6">
                        <p class="font-bold uppercase tracking-wide text-sm truncate max-w-[150px]">{{ $trx->customer_name }}</p>
                        <p class="text-xs text-slate-500 truncate max-w-[150px]">{{ $trx->customer_email }}</p>
                    </td>
                    <td class="px-8 py-6 font-medium text-slate-600 max-w-xs truncate">{{ $trx->event->title ?? '-' }}</td>
                    <td class="px-8 py-6 text-sm text-slate-500">{{ $trx->event->organization->name ?? '-' }}</td>
                    <td class="px-8 py-6 whitespace-nowrap">
                        @if(in_array($trx->status, ['settlement', 'success']))
                            <span class="px-3 py-1 bg-green-100 text-green-700 rounded-lg text-xs font-bold uppercase">Success</span>
                        @elseif($trx->status === 'pending')
                            <span class="px-3 py-1 bg-orange-100 text-orange-700 rounded-lg text-xs font-bold uppercase">Pending</span>
                        @else
                            <span class="px-3 py-1 bg-rose-100 text-rose-700 rounded-lg text-xs font-bold uppercase">{{ $trx->status }}</span>
                        @endif
                    </td>
                    <td class="px-8 py-6 font-black text-city-blue whitespace-nowrap text-right">Rp {{ number_format($trx->total_price, 0, ',', '.') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-8 py-10 text-center text-slate-500">Belum ada transaksi</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@else

{{-- Organizer Stats --}}
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-6 mb-10">
    <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm">
        <div class="w-12 h-12 bg-blue-50 text-city-blue rounded-2xl flex items-center justify-center mb-4">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        </div>
        <p class="text-slate-500 text-sm font-bold uppercase mb-1">Total Pendapatan</p>
        <h3 class="text-2xl font-black">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h3>
    </div>
    <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm">
        <div class="w-12 h-12 bg-green-50 text-green-600 rounded-2xl flex items-center justify-center mb-4">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z"></path></svg>
        </div>
        <p class="text-slate-500 text-sm font-bold uppercase mb-1">Tiket Terjual</p>
        <h3 class="text-2xl font-black">{{ number_format($ticketsSold, 0, ',', '.') }}</h3>
    </div>
    <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm">
        <div class="w-12 h-12 bg-orange-50 text-orange-600 rounded-2xl flex items-center justify-center mb-4">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        </div>
        <p class="text-slate-500 text-sm font-bold uppercase mb-1">Event Aktif</p>
        <h3 class="text-2xl font-black">{{ $activeEvents }} Event</h3>
    </div>
    <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm">
        <div class="w-12 h-12 bg-rose-50 text-rose-600 rounded-2xl flex items-center justify-center mb-4">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
        </div>
        <p class="text-slate-500 text-sm font-bold uppercase mb-1">Pesanan Pending</p>
        <h3 class="text-2xl font-black">{{ $pendingOrders }} Pesanan</h3>
    </div>
    <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm">
        <div class="w-12 h-12 bg-purple-50 text-purple-600 rounded-2xl flex items-center justify-center mb-4">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
        </div>
        <p class="text-slate-500 text-sm font-bold uppercase mb-1">Saldo Tersedia</p>
        <h3 class="text-2xl font-black">Rp {{ number_format($availableBalance ?? 0, 0, ',', '.') }}</h3>
    </div>
</div>

{{-- Chart & Stats Row --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-10">
    {{-- Tabbed Revenue Charts --}}
    <div class="lg:col-span-2 bg-white rounded-3xl border border-slate-100 shadow-sm p-6" x-data="{ chartTab: 'event' }">
        <div class="flex justify-between items-center mb-6">
            <h3 class="font-black text-lg">Grafik Pendapatan</h3>
            <div class="flex gap-2">
                <button @click="chartTab = 'daily'" :class="chartTab === 'daily' ? 'bg-city-navy text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'" class="px-4 py-1.5 rounded-xl text-xs font-bold transition">Harian</button>
                <button @click="chartTab = 'weekly'" :class="chartTab === 'weekly' ? 'bg-city-navy text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'" class="px-4 py-1.5 rounded-xl text-xs font-bold transition">Mingguan</button>
                <button @click="chartTab = 'event'" :class="chartTab === 'event' ? 'bg-city-navy text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'" class="px-4 py-1.5 rounded-xl text-xs font-bold transition">Per Event</button>
            </div>
        </div>

        {{-- Daily --}}
        <div x-show="chartTab === 'daily'" x-cloak>
            @if($dailyRevenue->count())
                @php $maxDaily = $dailyRevenue->max('revenue'); @endphp
                <div class="space-y-2">
                    @foreach($dailyRevenue->sortByDesc('date')->take(14) as $item)
                    <div>
                        <div class="flex justify-between text-sm mb-0.5">
                            <span class="font-medium text-slate-600">{{ \Carbon\Carbon::parse($item->date)->format('d M') }}</span>
                            <span class="text-city-blue font-bold">Rp {{ number_format($item->revenue, 0, ',', '.') }}</span>
                        </div>
                        <div class="w-full bg-slate-100 rounded-full h-2.5 overflow-hidden">
                            <div class="bg-gradient-to-r from-city-blue to-blue-700 h-2.5 rounded-full transition-all" style="width: {{ $maxDaily > 0 ? ($item->revenue / $maxDaily) * 100 : 0 }}%"></div>
                        </div>
                        <p class="text-xs text-slate-500 mt-0.5">{{ $item->sold }} tiket</p>
                    </div>
                    @endforeach
                </div>
            @else
                <p class="text-slate-500 text-sm">Belum ada data penjualan harian</p>
            @endif
        </div>

        {{-- Weekly --}}
        <div x-show="chartTab === 'weekly'" x-cloak>
            @if($weeklyRevenue->count())
                @php $maxWeekly = $weeklyRevenue->max('revenue'); @endphp
                <div class="space-y-2">
                    @foreach($weeklyRevenue->sortByDesc('week') as $item)
                    <div>
                        <div class="flex justify-between text-sm mb-0.5">
                            <span class="font-medium text-slate-600">Minggu {{ $item->week }}</span>
                            <span class="text-city-blue font-bold">Rp {{ number_format($item->revenue, 0, ',', '.') }}</span>
                        </div>
                        <div class="w-full bg-slate-100 rounded-full h-2.5 overflow-hidden">
                            <div class="bg-gradient-to-r from-city-blue to-blue-700 h-2.5 rounded-full transition-all" style="width: {{ $maxWeekly > 0 ? ($item->revenue / $maxWeekly) * 100 : 0 }}%"></div>
                        </div>
                        <p class="text-xs text-slate-500 mt-0.5">{{ $item->sold }} tiket</p>
                    </div>
                    @endforeach
                </div>
            @else
                <p class="text-slate-500 text-sm">Belum ada data penjualan mingguan</p>
            @endif
        </div>

        {{-- Per Event --}}
        <div x-show="chartTab === 'event'" x-cloak>
            @if($revenueByEvent->count())
                @php $maxRevenue = $revenueByEvent->max('revenue'); @endphp
                <div class="space-y-4">
                    @foreach($revenueByEvent->sortByDesc('revenue')->take(8) as $item)
                    <div>
                        <div class="flex justify-between text-sm mb-1">
                            <span class="font-bold truncate">{{ $item->event->title ?? 'Event #'.$item->event_id }}</span>
                            <span class="text-city-blue font-black">Rp {{ number_format($item->revenue, 0, ',', '.') }}</span>
                        </div>
                        <div class="w-full bg-slate-100 rounded-full h-3 overflow-hidden">
                            <div class="bg-gradient-to-r from-city-blue to-blue-700 h-3 rounded-full transition-all" style="width: {{ $maxRevenue > 0 ? ($item->revenue / $maxRevenue) * 100 : 0 }}%"></div>
                        </div>
                        <p class="text-xs text-slate-500 mt-0.5">{{ $item->sold }} tiket terjual</p>
                    </div>
                    @endforeach
                </div>
            @else
                <p class="text-slate-500 text-sm">Belum ada penjualan</p>
            @endif
        </div>
    </div>

    {{-- Right Column: Summary Cards --}}
    <div class="space-y-6">
        <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-6">
            <h3 class="font-black text-lg mb-4">Ringkasan</h3>
            <div class="space-y-4">
                <div class="flex justify-between items-center">
                    <span class="text-slate-500 text-sm">Total Event</span>
                    <span class="font-black">{{ $totalEvents }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-slate-500 text-sm">Event Aktif</span>
                    <span class="font-black text-green-600">{{ $activeEvents }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-slate-500 text-sm">Menunggu Approval</span>
                    <span class="font-black text-orange-500">{{ $pendingApprovalEvents }}</span>
                </div>
                <div class="border-t pt-4 flex justify-between items-center">
                    <span class="text-slate-500 text-sm">Transaksi Sukses</span>
                    <span class="font-black text-green-600">{{ $successCount ?? 0 }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-slate-500 text-sm">Transaksi Gagal</span>
                    <span class="font-black text-red-500">{{ $failedCount ?? 0 }}</span>
                </div>
                @if($topEvent)
                <div class="border-t pt-4">
                    <p class="text-xs text-slate-500 mb-1">Event Terlaris</p>
                    <p class="font-bold text-sm truncate">{{ $topEvent->event->title ?? '-' }}</p>
                    <p class="text-lg font-black text-city-blue">Rp {{ number_format($topEvent->revenue, 0, ',', '.') }}</p>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Recent Transactions --}}
<div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
    <div class="p-8 border-b flex justify-between items-center">
        <h3 class="font-black text-xl">Transaksi Terakhir</h3>
        <a href="{{ route('admin.transactions.index') }}" class="text-city-blue font-bold hover:underline">Lihat Semua</a>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead class="bg-slate-50 text-slate-500 uppercase text-[10px] font-black tracking-widest">
                <tr>
                    <th class="px-8 py-4">Tgl Transaksi</th>
                    <th class="px-8 py-4">Pembeli</th>
                    <th class="px-8 py-4">Event</th>
                    <th class="px-8 py-4">Status</th>
                    <th class="px-8 py-4 text-right">Total</th>
                </tr>
            </thead>
            <tbody class="divide-y border-t">
                @forelse($recentTransactions as $trx)
                <tr class="hover:bg-slate-50 transition">
                    <td class="px-8 py-6 text-sm text-slate-600 max-w-xs break-all">{{ $trx->created_at->format('d M y - H:i') }}<br><span class="text-xs text-slate-500">{{ $trx->order_id }}</span></td>
                    <td class="px-8 py-6">
                        <p class="font-bold uppercase tracking-wide text-sm truncate max-w-[150px]">{{ $trx->customer_name }}</p>
                        <p class="text-xs text-slate-500 truncate max-w-[150px]">{{ $trx->customer_email }}</p>
                    </td>
                    <td class="px-8 py-6 font-medium text-slate-600 max-w-xs truncate">{{ $trx->event->title ?? '-' }}</td>
                    <td class="px-8 py-6 whitespace-nowrap">
                        @if(in_array($trx->status, ['settlement', 'success']))
                            <span class="px-3 py-1 bg-green-100 text-green-700 rounded-lg text-xs font-bold uppercase">Success</span>
                        @elseif($trx->status === 'pending')
                            <span class="px-3 py-1 bg-orange-100 text-orange-700 rounded-lg text-xs font-bold uppercase">Pending</span>
                        @else
                            <span class="px-3 py-1 bg-rose-100 text-rose-700 rounded-lg text-xs font-bold uppercase">{{ $trx->status }}</span>
                        @endif
                    </td>
                    <td class="px-8 py-6 font-black text-city-blue whitespace-nowrap text-right">Rp {{ number_format($trx->total_price, 0, ',', '.') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-8 py-10 text-center text-slate-500">Belum ada transaksi</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endif
@endsection
