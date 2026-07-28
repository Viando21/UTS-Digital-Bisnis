<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Transaction;
use App\Models\Organization;
use App\Models\Withdrawal;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    private function dailyRevenueQuery($eventIds = null)
    {
        $query = Transaction::whereIn('status', ['settlement', 'success']);
        if ($eventIds !== null) {
            $query->whereIn('event_id', $eventIds);
        }
        return $query->whereDate('created_at', '>=', now()->subDays(30))
            ->selectRaw('DATE(created_at) as date, SUM(total_price) as revenue, COUNT(*) as sold')
            ->groupBy('date')->orderBy('date');
    }

    private function weeklyRevenueQuery($eventIds = null)
    {
        $query = Transaction::whereIn('status', ['settlement', 'success']);
        if ($eventIds !== null) {
            $query->whereIn('event_id', $eventIds);
        }
        return $query->whereDate('created_at', '>=', now()->subWeeks(12))
            ->selectRaw('YEARWEEK(created_at, 1) as week, SUM(total_price) as revenue, COUNT(*) as sold')
            ->groupBy('week')->orderBy('week');
    }

    public function index()
    {
        $user = Auth::user();

        if ($user->isSuperAdmin()) {

            $totalRevenue = Transaction::whereIn('status', ['settlement', 'success'])->sum('total_price');
            $ticketsSold = Transaction::whereIn('status', ['settlement', 'success'])->count();
            $activeEvents = Event::where('date', '>=', now())->count();
            $pendingOrders = Transaction::where('status', 'pending')->count();

            $pendingApprovalEvents = Event::where('is_approved', false)->count();
            $pendingOrganizations = Organization::where('is_active', false)->count();
            $totalOrganizations = Organization::count();

            $eventsPendingList = Event::with('organization')
                ->where('is_approved', false)
                ->latest()
                ->take(5)
                ->get();

            $orgsPendingList = Organization::where('is_active', false)
                ->latest()
                ->take(5)
                ->get();

            $recentTransactions = Transaction::with('event.organization')
                ->latest()
                ->take(5)
                ->get();

            $dailyRevenue = $this->dailyRevenueQuery()->get();
            $weeklyRevenue = $this->weeklyRevenueQuery()->get();

            $pendingWithdrawalsCount = Withdrawal::where('status', 'pending')->count();
            $pendingWithdrawals = Withdrawal::with('organization')
                ->where('status', 'pending')->latest()->take(5)->get();

            return view('admin.dashboard', compact(
                'totalRevenue', 'ticketsSold', 'activeEvents', 'pendingOrders',
                'pendingApprovalEvents', 'pendingOrganizations', 'totalOrganizations',
                'eventsPendingList', 'orgsPendingList', 'recentTransactions',
                'dailyRevenue', 'weeklyRevenue',
                'pendingWithdrawalsCount', 'pendingWithdrawals'
            ));

        } else {

            $orgId = $user->organization_id;
            $eventIds = Event::where('organization_id', $orgId)->pluck('id');

            $totalRevenue = Transaction::whereIn('event_id', $eventIds)
                ->whereIn('status', ['settlement', 'success'])->sum('total_price');
            $ticketsSold = Transaction::whereIn('event_id', $eventIds)
                ->whereIn('status', ['settlement', 'success'])->count();
            $activeEvents = Event::where('organization_id', $orgId)
                ->where('date', '>=', now())->count();
            $pendingOrders = Transaction::whereIn('event_id', $eventIds)
                ->where('status', 'pending')->count();

            $totalEvents = Event::where('organization_id', $orgId)->count();
            $pendingApprovalEvents = Event::where('organization_id', $orgId)
                ->where('is_approved', false)->count();

            $revenueByEvent = Transaction::whereIn('event_id', $eventIds)
                ->whereIn('status', ['settlement', 'success'])
                ->selectRaw('event_id, SUM(total_price) as revenue, COUNT(*) as sold')
                ->groupBy('event_id')
                ->with('event')
                ->get();

            $successCount = Transaction::whereIn('event_id', $eventIds)
                ->whereIn('status', ['settlement', 'success'])->count();
            $failedCount = Transaction::whereIn('event_id', $eventIds)
                ->whereNotIn('status', ['settlement', 'success', 'pending'])->count();

            $recentTransactions = Transaction::with('event')
                ->whereIn('event_id', $eventIds)
                ->latest()
                ->take(5)
                ->get();

            $topEvent = $revenueByEvent->sortByDesc('revenue')->first();

            $dailyRevenue = $this->dailyRevenueQuery($eventIds)->get();
            $weeklyRevenue = $this->weeklyRevenueQuery($eventIds)->get();

            $approvedWithdrawals = Withdrawal::where('organization_id', $orgId)
                ->where('status', 'approved')->sum('amount');
            $availableBalance = $totalRevenue - $approvedWithdrawals;

            return view('admin.dashboard', compact(
                'totalRevenue', 'ticketsSold', 'activeEvents', 'pendingOrders',
                'totalEvents', 'pendingApprovalEvents', 'revenueByEvent',
                'successCount', 'failedCount', 'recentTransactions', 'topEvent',
                'dailyRevenue', 'weeklyRevenue', 'availableBalance'
            ));
        }
    }
}
