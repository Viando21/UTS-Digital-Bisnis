<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransactionController extends Controller
{
    private function baseQuery(Request $request)
    {
        $user = Auth::user();
        $query = Transaction::with('event');

        if ($user->isSuperAdmin()) {
            $query->with('event.organization');
        } else {
            $eventIds = Event::where('organization_id', $user->organization_id)->pluck('id');
            $query->whereIn('event_id', $eventIds);
        }

        if ($search = $request->get('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('customer_name', 'LIKE', "%{$search}%")
                  ->orWhere('customer_email', 'LIKE', "%{$search}%")
                  ->orWhere('order_id', 'LIKE', "%{$search}%");
            });
        }

        if ($status = $request->get('status')) {
            if ($status === 'success') {
                $query->whereIn('status', ['settlement', 'success']);
            } else {
                $query->where('status', $status);
            }
        }

        return $query;
    }

    public function index(Request $request)
    {
        $query = $this->baseQuery($request);

        $totalAll = (clone $query)->count();
        $revenueAll = (clone $query)->whereIn('status', ['settlement', 'success'])->sum('total_price');
        $successAll = (clone $query)->whereIn('status', ['settlement', 'success'])->count();
        $pendingAll = (clone $query)->where('status', 'pending')->count();

        $transactions = $query->latest()->paginate(20)->withQueryString();

        return view('admin.transactions.index', compact(
            'transactions', 'totalAll', 'revenueAll', 'successAll', 'pendingAll'
        ));
    }

    public function export(Request $request)
    {
        $query = $this->baseQuery($request);
        $transactions = $query->latest()->get();

        $filename = 'transactions-' . now()->format('Y-m-d-His') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename={$filename}",
        ];

        $callback = function () use ($transactions) {
            $handle = fopen('php://output', 'w');
            fprintf($handle, chr(0xEF) . chr(0xBB) . chr(0xBF));

            fputcsv($handle, [
                'Order ID', 'Pembeli', 'Email', 'Telepon',
                'Event', 'Tanggal', 'Status', 'Total'
            ]);

            foreach ($transactions as $trx) {
                fputcsv($handle, [
                    $trx->order_id,
                    $trx->customer_name,
                    $trx->customer_email,
                    $trx->customer_phone,
                    $trx->event->title ?? '-',
                    $trx->created_at->format('d/m/Y H:i'),
                    $trx->status,
                    $trx->total_price,
                ]);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }
}