<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');

        $transactions = Transaction::with('event')
            ->when($search, fn($q, $s) => $q->where('order_id', 'LIKE', "%{$s}%")
                ->orWhere('customer_name', 'LIKE', "%{$s}%")
                ->orWhere('customer_email', 'LIKE', "%{$s}%"))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.transactions.index', compact('transactions'));
    }
}
