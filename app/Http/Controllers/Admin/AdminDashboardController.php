<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Transaction;
use App\Models\Organization;
use App\Models\Withdrawal;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AdminDashboardController extends Controller
{
    public function index(Request $request)
    {
        $period = $request->get('period', 'daily');
        $startDate = $request->get('start');
        $endDate = $request->get('end');

        $summary = $this->getSummary();
        $chartData = $this->getChartData($period, $startDate, $endDate);
        $events = $this->getEventRanking();
        $pendingApprovals = $this->getPendingApprovals();

        return view('admin.admin-dashboard', compact(
            'summary', 'chartData', 'period', 'events', 'pendingApprovals'
        ));
    }

    private function getSummary()
    {
        $successStatuses = ['settlement', 'success'];

        $totalRevenue = Transaction::whereIn('status', $successStatuses)->sum('total_price');
        $monthRevenue = Transaction::whereIn('status', $successStatuses)
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->sum('total_price');
        $successCount = Transaction::whereIn('status', $successStatuses)->count();
        $avgTransaction = $successCount > 0 ? $totalRevenue / $successCount : 0;
        $totalEvents = Event::count();
        $totalOrganizations = Organization::count();
        $totalUsers = User::count();
        $pendingWithdrawals = Withdrawal::where('status', 'pending')->sum('amount');

        return compact(
            'totalRevenue', 'monthRevenue', 'successCount', 'avgTransaction',
            'totalEvents', 'totalOrganizations', 'totalUsers', 'pendingWithdrawals'
        );
    }

    private function getChartData($period, $startDate = null, $endDate = null)
    {
        $successStatuses = ['settlement', 'success'];
        $query = Transaction::whereIn('status', $successStatuses);

        switch ($period) {
            case 'weekly':
                $start = $startDate ?: now()->subWeeks(12)->startOfWeek()->format('Y-m-d');
                $end = $endDate ?: now()->format('Y-m-d');
                $query->whereDate('created_at', '>=', $start)
                    ->whereDate('created_at', '<=', $end);
                $rows = $query->selectRaw('YEARWEEK(created_at, 1) as label, SUM(total_price) as revenue, COUNT(*) as count')
                    ->groupBy('label')->orderBy('label')->get();
                return [
                    'labels' => $rows->pluck('label')->map(fn($v) => 'Minggu ' . $v),
                    'revenue' => $rows->pluck('revenue'),
                    'count' => $rows->pluck('count'),
                ];

            case 'monthly':
                $start = $startDate ?: now()->startOfYear()->format('Y-m-d');
                $end = $endDate ?: now()->format('Y-m-d');
                $query->whereDate('created_at', '>=', $start)
                    ->whereDate('created_at', '<=', $end);
                $rows = $query->selectRaw("DATE_FORMAT(created_at, '%Y-%m') as label, SUM(total_price) as revenue, COUNT(*) as count")
                    ->groupBy('label')->orderBy('label')->get();
                $months = ['01'=>'Jan','02'=>'Feb','03'=>'Mar','04'=>'Apr','05'=>'Mei','06'=>'Jun',
                           '07'=>'Jul','08'=>'Agu','09'=>'Sep','10'=>'Okt','11'=>'Nov','12'=>'Des'];
                return [
                    'labels' => $rows->pluck('label')->map(fn($v) => $months[substr($v,5,2)] . ' ' . substr($v,0,4)),
                    'revenue' => $rows->pluck('revenue'),
                    'count' => $rows->pluck('count'),
                ];

            default: // daily
                $start = $startDate ?: now()->subDays(30)->format('Y-m-d');
                $end = $endDate ?: now()->format('Y-m-d');
                $query->whereDate('created_at', '>=', $start)
                    ->whereDate('created_at', '<=', $end);
                $rows = $query->selectRaw('DATE(created_at) as label, SUM(total_price) as revenue, COUNT(*) as count')
                    ->groupBy('label')->orderBy('label')->get();
                return [
                    'labels' => $rows->pluck('label')->map(fn($v) => \Carbon\Carbon::parse($v)->format('d M')),
                    'revenue' => $rows->pluck('revenue'),
                    'count' => $rows->pluck('count'),
                ];
        }
    }

    public function eventRevenue(Request $request)
    {
        $successStatuses = ['settlement', 'success'];
        $orgId = $request->get('organization_id');

        $query = Transaction::whereIn('status', $successStatuses)
            ->selectRaw('event_id, SUM(total_price) as revenue, COUNT(*) as sold')
            ->groupBy('event_id')
            ->with('event:id,title,organization_id');

        if ($orgId) {
            $eventIds = Event::where('organization_id', $orgId)->pluck('id');
            $query->whereIn('event_id', $eventIds);
        }

        return response()->json($query->get());
    }

    public function organizationRevenue()
    {
        $successStatuses = ['settlement', 'success'];

        $orgs = Organization::withCount(['events' => function ($q) {
            $q->whereHas('transactions', fn($t) => $t->whereIn('status', ['settlement', 'success']));
        }])->get();

        $data = [];
        foreach ($orgs as $org) {
            $revenue = Transaction::whereIn('status', $successStatuses)
                ->whereIn('event_id', Event::where('organization_id', $org->id)->pluck('id'))
                ->sum('total_price');
            if ($revenue > 0) {
                $data[] = [
                    'id' => $org->id,
                    'name' => $org->name,
                    'revenue' => $revenue,
                ];
            }
        }

        return response()->json($data);
    }

    private function getEventRanking()
    {
        $successStatuses = ['settlement', 'success'];
        return Transaction::whereIn('status', $successStatuses)
            ->selectRaw('event_id, SUM(total_price) as revenue, COUNT(*) as sold')
            ->groupBy('event_id')
            ->orderByDesc('revenue')
            ->take(10)
            ->with('event:id,title')
            ->get();
    }

    private function getPendingApprovals()
    {
        $events = Event::with('organization:id,name')
            ->where('is_approved', false)
            ->latest()->take(5)->get();
        $orgs = Organization::where('is_active', false)
            ->latest()->take(5)->get();
        $withdrawals = Withdrawal::with('organization:id,name')
            ->where('status', 'pending')->latest()->take(5)->get();

        return compact('events', 'orgs', 'withdrawals');
    }
}
