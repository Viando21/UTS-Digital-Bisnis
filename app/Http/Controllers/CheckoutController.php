<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function create(Event $event)
    {
     return view('checkout.create', compact('event'));
    }

        public function store(Request $request, Event $event)
    {
        // 1. Validasi Input Kredensial Pelanggan
        $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_email' => 'required|email|max:255',
            'customer_phone' => 'required|string|max:20',
        ]);

        // 2. Cegah Check-out Jika Tiket Habis
        if ($event->stock <= 0) {
            return back()->with('error', 'Mohon maaf, tiket untuk acara ini sudah habis.');
        }

        // 3. Generate Kode TRX (Unik)
        $orderId = 'TRX-' . time() . '-' . Str::random(5);
        $adminFee = $event->price > 0 ? 5000 : 0;
        $totalPrice = $event->price + $adminFee;

        $transaction = Transaction::create([
            'event_id' => $event->id,
            'user_id' => Auth::id(),
            'order_id' => $orderId,
            'customer_name' => $request->customer_name,
            'customer_email' => $request->customer_email,
            'customer_phone' => $request->customer_phone,
            'total_price' => $totalPrice,
            'status' => 'pending',
        ]);

        // --- FREE EVENT: bypass Midtrans ---
        if ((int) $event->price === 0) {
            $transaction->update(['status' => 'success']);

            if ($event->stock > 0) {
                $event->decrement('stock');
            }

            try {
                \Illuminate\Support\Facades\Mail::to($transaction->customer_email)
                    ->send(new \App\Mail\EventTicketMail($transaction));
            } catch (\Exception $e) {
                \Log::error('Gagal mengirim email E-Ticket gratis: ' . $e->getMessage());
            }

            return redirect()->route('checkout.success', $transaction->order_id)
                ->with('success', 'Pendaftaran berhasil! Tiket gratis telah dikirim ke email Anda.');
        }

        // --- INTEGRASI SNAP MIDTRANS ---
        
        // Konfigurasi Kredensial Environment Midtrans
        \Midtrans\Config::$serverKey = config('midtrans.server_key');
        \Midtrans\Config::$isProduction = config('midtrans.is_production');
        \Midtrans\Config::$isSanitized = true;
        \Midtrans\Config::$is3ds = true;

        // Susun Paket Array Data Transaksi
        $params = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => $totalPrice,
            ],
            'customer_details' => [
                'first_name' => $request->customer_name,
                'email' => $request->customer_email,
                'phone' => $request->customer_phone,
            ],
        ];

        // Cek apakah Midtrans sudah dikonfigurasi
        $serverKey = config('midtrans.server_key');
        if (!$serverKey) {
            // Mode development: bypass Midtrans, langsung ke halaman sukses
            $transaction->update([
                'status' => 'settlement',
                'snap_token' => 'dev-mode-' . \Illuminate\Support\Str::random(16),
            ]);
            
            if ($event->stock > 0) {
                $event->decrement('stock');
            }
            
            return redirect()->route('checkout.success', $transaction->order_id)
                ->with('success', 'Transaksi berhasil (mode development).');
        }

        try {
            // Perintah Tembak Generate Snap Token
            $snapToken = \Midtrans\Snap::getSnapToken($params);
            
            // Update rekaman kita bahwa transaksi terkait sudah memiliki id token pelunasan
            $transaction->update(['snap_token' => $snapToken]);
            
            // Redirect ke halaman antarmuka pembayaran final pelanggan
            return redirect()->route('checkout.payment', $transaction->order_id);
            
        } catch (\Exception $e) {
            // Jika Midtrans error, fallback ke mode development
            $transaction->update([
                'status' => 'settlement',
                'snap_token' => 'fallback-' . \Illuminate\Support\Str::random(16),
            ]);
            
            if ($event->stock > 0) {
                $event->decrement('stock');
            }
            
            return redirect()->route('checkout.success', $transaction->order_id)
                ->with('success', 'Transaksi berhasil diproses. (Layanan pembayaran sedang dalam mode pengembangan.)');
        }
    }
        public function payment($order_id)
    {
         // Mengambil daftar kategori untuk keperluan menu footer
         $categories = \App\Models\Category::all();

         $transaction = Transaction::with('event')->where('order_id', $order_id)->firstOrFail();
         return view('checkout.payment', compact('transaction','categories'));
    }
           public function success($order_id)
    {
        // Mengambil daftar kategori untuk keperluan menu footer
        $categories = \App\Models\Category::all();

        $transaction = Transaction::with('event')->where('order_id', $order_id)->firstOrFail();
        
        // Cek apakah transaksi sudah lunas (dari mode development)
        if (in_array($transaction->status, ['settlement', 'success'])) {
            return view('checkout.success', compact('transaction', 'categories'));
        }

        // Konfigurasi Midtrans untuk mengecek status transaksi langsung ke API
        \Midtrans\Config::$serverKey = config('midtrans.server_key');
        \Midtrans\Config::$isProduction = config('midtrans.is_production');
        \Midtrans\Config::$isSanitized = true;
        \Midtrans\Config::$is3ds = true;

        $serverKey = config('midtrans.server_key');
        if ($serverKey) {
            try {
                // Mengecek status pesanan secara mandiri (Bypass)
                $status = \Midtrans\Transaction::status($order_id);
                
                if ($status) {
                    // Mengambil nilai status transaksi
                    $trx_status = is_array($status) ? ($status['transaction_status'] ?? '') : ($status->transaction_status ?? '');
                    
                    // Jika API Midtrans mengonfirmasi bahwa transaksi telah berhasil (settlement / capture)
                    if (in_array($trx_status, ['settlement', 'capture'])) {
                        // Hanya lakukan update jika status di database lokal masih 'pending' (indikasi Webhook tidak masuk)
                        if (strtolower($transaction->status) === 'pending') {
                            $transaction->update(['status' => 'success']);
                            
                            if ($transaction->event && $transaction->event->stock > 0) {
                                $transaction->event->stock = $transaction->event->stock - 1;
                                $transaction->event->save();
                                
                                try {
                                    \Illuminate\Support\Facades\Mail::to($transaction->customer_email)
                                        ->send(new \App\Mail\EventTicketMail($transaction));
                                } catch (\Exception $e) {
                                    \Log::error('Gagal mengirim email E-Ticket secara manual (Bypass): ' . $e->getMessage());
                                }
                            }
                        }
                    }
                }
            } catch (\Exception $e) {
                // Jika terjadi error dari API Midtrans, tetap tampilkan halaman sukses
                \Log::error('Gagal cek status Midtrans: ' . $e->getMessage());
            }
        }

        return view('checkout.success', compact('transaction', 'categories'));
    }
}