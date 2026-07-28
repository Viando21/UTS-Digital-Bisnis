<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\Review;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function store(Request $request, Event $event)
    {
        $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'review' => 'nullable|string|max:1000',
        ]);

        if (!Auth::check()) {
            return back()->with('error', 'Silakan login terlebih dahulu untuk memberikan ulasan.');
        }

        $existing = Review::where('event_id', $event->id)
            ->where('user_id', Auth::id())
            ->first();

        if ($existing) {
            return back()->with('error', 'Anda sudah memberikan ulasan untuk acara ini.');
        }

        $hasTicket = Transaction::where('event_id', $event->id)
            ->where('customer_email', Auth::user()->email)
            ->whereIn('status', ['settlement', 'success'])
            ->exists();

        if (!$hasTicket) {
            return back()->with('error', 'Anda harus membeli tiket acara ini terlebih dahulu untuk memberikan ulasan.');
        }

        Review::create([
            'event_id' => $event->id,
            'user_id' => Auth::id(),
            'organization_id' => $event->organization_id,
            'rating' => $request->rating,
            'review' => $request->review,
        ]);

        return back()->with('success', 'Terima kasih atas ulasan Anda!');
    }
}
