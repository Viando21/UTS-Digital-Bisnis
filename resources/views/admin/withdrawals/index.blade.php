@extends('layouts.admin')
@section('title', 'Pencairan Dana')
@section('page_title', 'Pencairan Dana')
@section('page_subtitle', Auth::user()->isSuperAdmin() ? 'Kelola pencairan dana organisasi' : 'Riwayat pencairan dana organisasi Anda')

@section('content')

{{-- SuperAdmin: stats --}}
@if(Auth::user()->isSuperAdmin())
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
    <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm">
        <p class="text-slate-500 text-sm font-bold uppercase mb-1">Total Pengajuan</p>
        <h3 class="text-2xl font-black">{{ $withdrawals->total() }}</h3>
    </div>
    <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm">
        <p class="text-slate-500 text-sm font-bold uppercase mb-1">Pending</p>
        <h3 class="text-2xl font-black text-orange-500">{{ \App\Models\Withdrawal::where('status', 'pending')->count() }}</h3>
    </div>
    <div class="bg-white p-6 rounded-3xl border border-slate-100 shadow-sm">
        <p class="text-slate-500 text-sm font-bold uppercase mb-1">Disetujui</p>
        <h3 class="text-2xl font-black text-green-600">{{ \App\Models\Withdrawal::where('status', 'approved')->sum('amount') > 0 ? 'Rp ' . number_format(\App\Models\Withdrawal::where('status', 'approved')->sum('amount'), 0, ',', '.') : 'Rp 0' }}</h3>
    </div>
</div>
@endif

{{-- Organizer: balance info + create button --}}
@if(!Auth::user()->isSuperAdmin())
<div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-6 mb-6 flex items-center justify-between">
    <div>
        <p class="text-slate-500 text-sm font-bold uppercase mb-1">Saldo Tersedia untuk Dicairkan</p>
        <h3 class="text-3xl font-black text-city-blue">Rp {{ number_format($availableBalance ?? 0, 0, ',', '.') }}</h3>
    </div>
    <a href="{{ route('admin.withdrawals.create') }}" class="px-6 py-3 bg-city-navy text-white rounded-xl font-bold hover:bg-blue-900 transition text-sm">
        + Ajukan Pencairan
    </a>
</div>
@endif

{{-- Withdrawals Table --}}
<div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
    <div class="p-8 border-b">
        <h3 class="font-black text-xl">Riwayat Pencairan</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead class="bg-slate-50 text-slate-500 uppercase text-[10px] font-black tracking-widest">
                <tr>
                    @if(Auth::user()->isSuperAdmin())
                    <th class="px-8 py-4">Organisasi</th>
                    @endif
                    <th class="px-8 py-4">Tanggal</th>
                    <th class="px-8 py-4">Jumlah</th>
                    <th class="px-8 py-4">Bank</th>
                    <th class="px-8 py-4">No. Rekening</th>
                    <th class="px-8 py-4">Atas Nama</th>
                    <th class="px-8 py-4">Status</th>
                    @if(Auth::user()->isSuperAdmin())
                    <th class="px-8 py-4">Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody class="divide-y border-t">
                @forelse($withdrawals as $wd)
                <tr class="hover:bg-slate-50 transition">
                    @if(Auth::user()->isSuperAdmin())
                    <td class="px-8 py-6 font-bold text-sm">{{ $wd->organization->name ?? '-' }}</td>
                    @endif
                    <td class="px-8 py-6 text-sm text-slate-600">{{ $wd->created_at->format('d M Y - H:i') }}</td>
                    <td class="px-8 py-6 font-black text-city-blue">Rp {{ number_format($wd->amount, 0, ',', '.') }}</td>
                    <td class="px-8 py-6 text-sm">{{ $wd->bank_name }}</td>
                    <td class="px-8 py-6 text-sm font-mono">{{ $wd->account_number }}</td>
                    <td class="px-8 py-6 text-sm">{{ $wd->account_name }}</td>
                    <td class="px-8 py-6 whitespace-nowrap">
                        @if($wd->status === 'approved')
                            <span class="px-3 py-1 bg-green-100 text-green-700 rounded-lg text-xs font-bold uppercase">Disetujui</span>
                        @elseif($wd->status === 'rejected')
                            <span class="px-3 py-1 bg-rose-100 text-rose-700 rounded-lg text-xs font-bold uppercase" title="{{ $wd->notes }}">Ditolak</span>
                        @else
                            <span class="px-3 py-1 bg-orange-100 text-orange-700 rounded-lg text-xs font-bold uppercase">Pending</span>
                        @endif
                    </td>
                    @if(Auth::user()->isSuperAdmin() && $wd->status === 'pending')
                    <td class="px-8 py-6">
                        <div class="flex gap-2">
                            <form action="{{ route('admin.withdrawals.approve', $wd) }}" method="POST">
                                @csrf
                                <button type="submit" class="px-3 py-1.5 bg-green-500 text-white rounded-lg text-xs font-bold hover:bg-green-600 transition">Setujui</button>
                            </form>
                            <button @click="document.getElementById('reject-modal-{{ $wd->id }}').classList.remove('hidden')" class="px-3 py-1.5 bg-rose-500 text-white rounded-lg text-xs font-bold hover:bg-rose-600 transition">Tolak</button>
                        </div>

                        {{-- Reject Modal --}}
                        <div id="reject-modal-{{ $wd->id }}" class="hidden fixed inset-0 bg-black/40 z-50 flex items-center justify-center" @click.self="document.getElementById('reject-modal-{{ $wd->id }}').classList.add('hidden')">
                            <div class="bg-white rounded-3xl p-8 w-full max-w-md mx-4 shadow-xl">
                                <h3 class="font-black text-lg mb-4">Tolak Pencairan</h3>
                                <form action="{{ route('admin.withdrawals.reject', $wd) }}" method="POST">
                                    @csrf
                                    <div class="mb-4">
                                        <label class="block text-sm font-bold text-slate-600 mb-2">Alasan Penolakan (opsional)</label>
                                        <textarea name="notes" rows="3" class="w-full border border-slate-200 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-city-blue focus:border-transparent outline-none" placeholder="Masukkan alasan..."></textarea>
                                    </div>
                                    <div class="flex gap-3 justify-end">
                                        <button type="button" @click="document.getElementById('reject-modal-{{ $wd->id }}').classList.add('hidden')" class="px-5 py-2.5 bg-slate-100 text-slate-600 rounded-xl font-bold text-sm hover:bg-slate-200 transition">Batal</button>
                                        <button type="submit" class="px-5 py-2.5 bg-rose-500 text-white rounded-xl font-bold text-sm hover:bg-rose-600 transition">Ya, Tolak</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </td>
                    @elseif(Auth::user()->isSuperAdmin())
                    <td class="px-8 py-6 text-sm text-slate-500">
                        @if($wd->notes)
                        <span title="{{ $wd->notes }}" class="cursor-help underline decoration-dotted">{{ $wd->notes }}</span>
                        @else
                        -
                        @endif
                    </td>
                    @endif
                </tr>
                @empty
                <tr>
                    <td colspan="{{ Auth::user()->isSuperAdmin() ? 8 : 6 }}" class="px-8 py-10 text-center text-slate-500">Belum ada pengajuan pencairan dana</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($withdrawals->hasPages())
    <div class="p-6 border-t">
        {{ $withdrawals->links() }}
    </div>
    @endif
</div>
@endsection
