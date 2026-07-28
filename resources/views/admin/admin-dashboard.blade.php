@extends('layouts.admin')
@section('title', 'Dashboard Analitik')
@section('page_title', 'Dashboard Analitik')
@section('page_subtitle', 'Ringkasan pendapatan platform real-time')

@push('head')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
@endpush

@section('content')

{{-- Summary Cards --}}
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
    <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-blue-50 text-city-blue rounded-2xl flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
            <span class="text-xs font-bold text-green-600 bg-green-50 px-3 py-1 rounded-full">+{{ number_format($summary['monthRevenue'] > 0 ? ($summary['monthRevenue'] / max($summary['totalRevenue'], 1)) * 100 : 0, 1) }}% bulan ini</span>
        </div>
        <p class="text-slate-500 text-sm font-bold uppercase mb-1">Total Pendapatan</p>
        <h3 class="text-2xl font-black">Rp {{ number_format($summary['totalRevenue'], 0, ',', '.') }}</h3>
        <p class="text-xs text-slate-500 mt-1">Bulan ini: Rp {{ number_format($summary['monthRevenue'], 0, ',', '.') }}</p>
    </div>

    <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-green-50 text-green-600 rounded-2xl flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
        </div>
        <p class="text-slate-500 text-sm font-bold uppercase mb-1">Transaksi Sukses</p>
        <h3 class="text-2xl font-black">{{ number_format($summary['successCount'], 0, ',', '.') }}</h3>
        <p class="text-xs text-slate-500 mt-1">Rata-rata: Rp {{ number_format($summary['avgTransaction'], 0, ',', '.') }}/transaksi</p>
    </div>

    <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-orange-50 text-orange-600 rounded-2xl flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
            </div>
        </div>
        <p class="text-slate-500 text-sm font-bold uppercase mb-1">Event Terdaftar</p>
        <h3 class="text-2xl font-black">{{ $summary['totalEvents'] }} Event</h3>
        <p class="text-xs text-slate-500 mt-1">{{ $summary['totalOrganizations'] }} organisasi aktif</p>
    </div>

    <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 bg-purple-50 text-purple-600 rounded-2xl flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
            </div>
        </div>
        <p class="text-slate-500 text-sm font-bold uppercase mb-1">Total Pengguna</p>
        <h3 class="text-2xl font-black">{{ $summary['totalUsers'] }}</h3>
        <p class="text-xs text-slate-500 mt-1">Pending withdraw: Rp {{ number_format($summary['pendingWithdrawals'], 0, ',', '.') }}</p>
    </div>
</div>

{{-- Chart Section --}}
<div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-6 mb-10">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
        <h3 class="font-black text-lg">Grafik Tren Pendapatan</h3>
        <div class="flex gap-2">
            <a href="{{ request()->fullUrlWithQuery(['period' => 'daily']) }}" class="px-4 py-2 rounded-xl text-sm font-bold transition {{ $period === 'daily' ? 'bg-city-navy text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">Harian</a>
            <a href="{{ request()->fullUrlWithQuery(['period' => 'weekly']) }}" class="px-4 py-2 rounded-xl text-sm font-bold transition {{ $period === 'weekly' ? 'bg-city-navy text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">Mingguan</a>
            <a href="{{ request()->fullUrlWithQuery(['period' => 'monthly']) }}" class="px-4 py-2 rounded-xl text-sm font-bold transition {{ $period === 'monthly' ? 'bg-city-navy text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">Bulanan</a>
        </div>
    </div>

    <div class="relative" style="height: 300px;">
        <canvas id="revenueChart"></canvas>
    </div>
</div>

{{-- Organization Revenue & Event Ranking --}}
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-10">
    {{-- Organization Revenue --}}
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-6">
        <h3 class="font-black text-lg mb-4">Pendapatan per Organisasi</h3>
        <div class="relative" style="height: 250px;">
            <canvas id="orgChart"></canvas>
        </div>
    </div>

    {{-- Event Ranking --}}
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-6">
        <h3 class="font-black text-lg mb-4">Event Terlaris (Top 10)</h3>
        <div class="space-y-3">
            @forelse($events as $i => $event)
            <div class="flex items-center gap-3">
                <span class="w-6 h-6 rounded-full bg-city-navy text-white text-xs font-bold flex items-center justify-center shrink-0">{{ $i + 1 }}</span>
                <div class="flex-1 min-w-0">
                    <p class="font-bold text-sm truncate">{{ $event->event->title ?? 'Event #'.$event->event_id }}</p>
                    <p class="text-xs text-slate-500">{{ $event->sold }} tiket terjual</p>
                </div>
                <span class="font-black text-city-blue shrink-0">Rp {{ number_format($event->revenue, 0, ',', '.') }}</span>
            </div>
            @empty
            <p class="text-slate-500 text-sm">Belum ada penjualan</p>
            @endforelse
        </div>
    </div>
</div>

{{-- Pending Approvals --}}
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-10">
    @if($pendingApprovals['events']->count())
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="p-5 border-b flex justify-between items-center">
            <h3 class="font-black text-sm">Event Perlu Disetujui</h3>
            <a href="{{ route('admin.events.index') }}" class="text-city-blue font-bold text-xs hover:underline">Lihat</a>
        </div>
        <div class="divide-y">
            @foreach($pendingApprovals['events'] as $ev)
            <div class="p-4 flex items-center justify-between">
                <div class="min-w-0">
                    <p class="font-bold text-sm truncate">{{ $ev->title }}</p>
                    <p class="text-xs text-slate-500">{{ $ev->organization->name ?? '-' }}</p>
                </div>
                <form action="{{ route('admin.events.approve', $ev) }}" method="POST">
                    @csrf
                    <button type="submit" class="px-3 py-1.5 bg-green-500 text-white rounded-lg text-xs font-bold hover:bg-green-600">Setujui</button>
                </form>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    @if($pendingApprovals['orgs']->count())
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="p-5 border-b flex justify-between items-center">
            <h3 class="font-black text-sm">Organisasi Baru</h3>
            <a href="{{ route('admin.organizations.index') }}" class="text-city-blue font-bold text-xs hover:underline">Lihat</a>
        </div>
        <div class="divide-y">
            @foreach($pendingApprovals['orgs'] as $org)
            <div class="p-4 flex items-center justify-between">
                <div class="min-w-0">
                    <p class="font-bold text-sm truncate">{{ $org->name }}</p>
                    <p class="text-xs text-slate-500">{{ $org->created_at->diffForHumans() }}</p>
                </div>
                <a href="{{ route('admin.organizations.edit', $org) }}" class="px-3 py-1.5 bg-city-blue text-white rounded-lg text-xs font-bold hover:bg-blue-600">Aktifkan</a>
            </div>
            @endforeach
        </div>
    </div>
    @endif

    @if($pendingApprovals['withdrawals']->count())
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="p-5 border-b flex justify-between items-center">
            <h3 class="font-black text-sm">Pencairan Dana</h3>
            <a href="{{ route('admin.withdrawals.index') }}" class="text-city-blue font-bold text-xs hover:underline">Lihat</a>
        </div>
        <div class="divide-y">
            @foreach($pendingApprovals['withdrawals'] as $wd)
            <div class="p-4 flex items-center justify-between">
                <div class="min-w-0">
                    <p class="font-bold text-sm truncate">{{ $wd->organization->name ?? '-' }}</p>
                    <p class="text-xs text-slate-500">Rp {{ number_format($wd->amount, 0, ',', '.') }}</p>
                </div>
                <form action="{{ route('admin.withdrawals.approve', $wd) }}" method="POST">
                    @csrf
                    <button type="submit" class="px-3 py-1.5 bg-green-500 text-white rounded-lg text-xs font-bold hover:bg-green-600">Setujui</button>
                </form>
            </div>
            @endforeach
        </div>
    </div>
    @endif
</div>

{{-- Event Drill-down --}}
<div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-6 mb-10">
    <div class="flex justify-between items-center mb-4">
        <h3 class="font-black text-lg">Detail Pendapatan per Event</h3>
        <select id="orgFilter" class="px-4 py-2 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-city-blue outline-none">
            <option value="">Semua Organisasi</option>
        </select>
    </div>
    <div class="relative" style="height: 300px;">
        <canvas id="eventDetailChart"></canvas>
    </div>
</div>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Colors
    const colors = [
        '#6CABDD', '#1C2F5B', '#10B981', '#F59E0B', '#EF4444',
        '#8B5CF6', '#EC4899', '#14B8A6', '#F97316', '#6366F1'
    ];

    // 1. Revenue Trend Chart
    const revCtx = document.getElementById('revenueChart').getContext('2d');
    new Chart(revCtx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($chartData['labels']) !!},
            datasets: [{
                label: 'Pendapatan (Rp)',
                data: {!! json_encode($chartData['revenue']) !!},
                backgroundColor: 'rgba(108, 171, 221, 0.6)',
                borderColor: '#6CABDD',
                borderWidth: 2,
                borderRadius: 4,
                yAxisID: 'y'
            }, {
                label: 'Transaksi',
                data: {!! json_encode($chartData['count']) !!},
                backgroundColor: 'rgba(28, 47, 91, 0.1)',
                borderColor: '#1C2F5B',
                borderWidth: 2,
                type: 'line',
                tension: 0.3,
                yAxisID: 'y1'
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            interaction: { intersect: false, mode: 'index' },
            plugins: {
                legend: { position: 'top', labels: { usePointStyle: true, boxWidth: 8 } }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: { callback: v => 'Rp ' + (v/1000).toFixed(0) + 'k' },
                    grid: { color: 'rgba(0,0,0,0.05)' }
                },
                y1: {
                    beginAtZero: true,
                    position: 'right',
                    grid: { display: false },
                    ticks: { stepSize: 1 }
                }
            }
        }
    });

    // 2. Organization Revenue Chart
    fetch('{{ route("admin.dashboard.analytics.org-revenue") }}')
        .then(r => r.json())
        .then(data => {
            const orgCtx = document.getElementById('orgChart').getContext('2d');
            new Chart(orgCtx, {
                type: 'doughnut',
                data: {
                    labels: data.map(d => d.name),
                    datasets: [{
                        data: data.map(d => d.revenue),
                        backgroundColor: colors.slice(0, data.length),
                        borderWidth: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'right',
                            labels: { boxWidth: 12, padding: 12, font: { size: 11 } }
                        }
                    }
                }
            });

            // Populate filter
            const sel = document.getElementById('orgFilter');
            data.forEach(d => {
                const opt = document.createElement('option');
                opt.value = d.id;
                opt.textContent = d.name;
                sel.appendChild(opt);
            });
        });

    // 3. Event Detail Chart (drill-down)
    let eventChart = null;
    function loadEventChart(orgId) {
        let url = '{{ route("admin.dashboard.analytics.event-revenue") }}';
        if (orgId) url += '?organization_id=' + orgId;

        fetch(url)
            .then(r => r.json())
            .then(data => {
                const ctx = document.getElementById('eventDetailChart').getContext('2d');

                if (eventChart) eventChart.destroy();

                eventChart = new Chart(ctx, {
                    type: 'bar',
                    data: {
                        labels: data.map(d => d.event?.title ?? 'Event #' + d.event_id),
                        datasets: [{
                            label: 'Pendapatan (Rp)',
                            data: data.map(d => d.revenue),
                            backgroundColor: data.map((_, i) => colors[i % colors.length]),
                            borderRadius: 4
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        indexAxis: 'y',
                        plugins: {
                            legend: { display: false }
                        },
                        scales: {
                            x: {
                                beginAtZero: true,
                                ticks: { callback: v => 'Rp ' + (v/1000).toFixed(0) + 'k' }
                            }
                        }
                    }
                });
            });
    }

    loadEventChart('');

    document.getElementById('orgFilter').addEventListener('change', function () {
        loadEventChart(this.value);
    });
});
</script>
@endpush
