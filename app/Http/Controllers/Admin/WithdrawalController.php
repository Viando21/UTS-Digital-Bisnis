<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Transaction;
use App\Models\Withdrawal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WithdrawalController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $availableBalance = 0;

        if ($user->isSuperAdmin()) {
            $withdrawals = Withdrawal::with('organization')->latest()->paginate(20);
        } else {
            $orgId = $user->organization_id;
            $withdrawals = Withdrawal::where('organization_id', $orgId)->latest()->paginate(20);

            $totalRevenue = Transaction::whereIn('event_id', Event::where('organization_id', $orgId)->pluck('id'))
                ->whereIn('status', ['settlement', 'success'])->sum('total_price');
            $approvedWithdrawals = Withdrawal::where('organization_id', $orgId)
                ->where('status', 'approved')->sum('amount');
            $availableBalance = $totalRevenue - $approvedWithdrawals;
        }

        return view('admin.withdrawals.index', compact('withdrawals', 'availableBalance'));
    }

    public function create()
    {
        $user = Auth::user();
        $orgId = $user->organization_id;

        $totalRevenue = Transaction::whereIn('event_id', Event::where('organization_id', $orgId)->pluck('id'))
            ->whereIn('status', ['settlement', 'success'])->sum('total_price');
        $approvedWithdrawals = Withdrawal::where('organization_id', $orgId)
            ->where('status', 'approved')->sum('amount');
        $availableBalance = $totalRevenue - $approvedWithdrawals;

        return view('admin.withdrawals.create', compact('availableBalance'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();
        $orgId = $user->organization_id;

        $totalRevenue = Transaction::whereIn('event_id', Event::where('organization_id', $orgId)->pluck('id'))
            ->whereIn('status', ['settlement', 'success'])->sum('total_price');
        $approvedWithdrawals = Withdrawal::where('organization_id', $orgId)
            ->where('status', 'approved')->sum('amount');
        $availableBalance = $totalRevenue - $approvedWithdrawals;

        $validated = $request->validate([
            'amount' => 'required|integer|min:10000|max:' . $availableBalance,
            'bank_name' => 'required|string|max:100',
            'account_number' => 'required|string|max:50',
            'account_name' => 'required|string|max:100',
        ]);

        Withdrawal::create([
            'organization_id' => $orgId,
            'amount' => $validated['amount'],
            'bank_name' => $validated['bank_name'],
            'account_number' => $validated['account_number'],
            'account_name' => $validated['account_name'],
            'status' => 'pending',
        ]);

        return redirect()->route('admin.withdrawals.index')
            ->with('success', 'Pengajuan pencairan dana berhasil dikirim dan menunggu persetujuan.');
    }

    public function approve(Withdrawal $withdrawal)
    {
        $user = Auth::user();
        if (!$user->isSuperAdmin()) {
            abort(403);
        }

        $withdrawal->update(['status' => 'approved']);

        return redirect()->route('admin.withdrawals.index')
            ->with('success', 'Pencairan dana sebesar Rp ' . number_format($withdrawal->amount, 0, ',', '.') . ' telah disetujui.');
    }

    public function reject(Request $request, Withdrawal $withdrawal)
    {
        $user = Auth::user();
        if (!$user->isSuperAdmin()) {
            abort(403);
        }

        $validated = $request->validate([
            'notes' => 'nullable|string|max:500',
        ]);

        $withdrawal->update([
            'status' => 'rejected',
            'notes' => $validated['notes'] ?? null,
        ]);

        return redirect()->route('admin.withdrawals.index')
            ->with('success', 'Pencairan dana telah ditolak.');
    }
}
