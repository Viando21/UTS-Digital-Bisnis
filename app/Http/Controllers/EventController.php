<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Organization;
use Illuminate\Http\Request;

class EventController extends Controller
{
    public function show(Event $event)
    {
        if (!$event->is_approved && !auth()->user()?->isSuperAdmin()) {
            $orgCheck = auth()->user() && auth()->user()->organization_id === $event->organization_id;
            if (!$orgCheck) {
                abort(404);
            }
        }

        $categories = \App\Models\Category::all();
        $event->load('category', 'reviews.user', 'organization');
        return view('event-detail', compact('categories', 'event'));
    }

    public function checkout()
    {
        return view('checkout');
    }

    public function ticket()
    {
        return view('ticket');
    }

    public function organizerProfile(Organization $organization)
    {
        $events = Event::with(['category', 'reviews.user'])
            ->where('organization_id', $organization->id)
            ->approved()
            ->where('date', '>=', now())
            ->orderBy('date', 'asc')
            ->get();

        $pastEvents = Event::with(['category', 'reviews.user'])
            ->where('organization_id', $organization->id)
            ->approved()
            ->where('date', '<', now())
            ->orderBy('date', 'desc')
            ->get();

        $totalReviews = $pastEvents->sum(fn($e) => $e->reviews->count());
        $averageRating = $pastEvents->count() > 0
            ? round($pastEvents->avg(fn($e) => $e->reviews->avg('rating')), 1)
            : 0;

        return view('organizer-profile', compact('organization', 'events', 'pastEvents', 'totalReviews', 'averageRating'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'date' => 'required|date',
            'location' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|numeric|min:1',
            'poster' => 'nullable|image|max:2048'
        ]);

        if ($request->hasFile('poster')) {
            $data['poster_path'] = $request->file('poster')->store('posters', 'public');
        }

        \App\Models\Event::create($data);

        return redirect()->route('admin.events.index')->with('success', 'Data Event berhasil ditambahkan.');
    }

    public function update(Request $request, Event $event)
    {
        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'date' => 'required|date',
            'location' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|numeric|min:1',
            'poster' => 'nullable|image|max:2048'
        ]);

        if ($request->hasFile('poster')) {
            if ($event->poster_path) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($event->poster_path);
            }
            $data['poster_path'] = $request->file('poster')->store('posters', 'public');
        }

        $event->update($data);
        return redirect()->route('admin.events.index')->with('success', 'Event berhasil diperbarui.');
    }
}
