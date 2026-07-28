<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EventController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $query = Event::with('category');

        if ($user->isSuperAdmin()) {
            $query->with('organization');
        } else {
            $query->where('organization_id', $user->organization_id);
        }

        $events = $query->latest()->paginate(10);
        return view('admin.events.index', compact('events'));
    }

    public function create()
    {
        $categories = \App\Models\Category::all();
        return view('admin.events.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id' => 'required',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'date' => 'required|date',
            'location' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|numeric|min:1',
            'poster' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048'
        ]);

        if ($request->hasFile('poster')) {
            $data['poster_path'] = $request->file('poster')->store('posters', 'public');
        }

        if (!Auth::user()->isSuperAdmin()) {
            $data['organization_id'] = Auth::user()->organization_id;
            $data['is_approved'] = false;
        }

        Event::create($data);

        $message = Auth::user()->isSuperAdmin()
            ? 'Data Event berhasil ditambahkan.'
            : 'Event berhasil dibuat. Menunggu persetujuan SuperAdmin untuk publikasi.';

        return redirect()->route('admin.events.index')->with('success', $message);
    }

    public function show(Event $event)
    {
        //
    }

    public function edit(Event $event)
    {
        $this->authorizeAccess($event);
        $categories = \App\Models\Category::all();
        return view('admin.events.edit', compact('event', 'categories'));
    }

    public function update(Request $request, Event $event)
    {
        $this->authorizeAccess($event);

        $data = $request->validate([
            'category_id' => 'required',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'date' => 'required|date',
            'location' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|numeric|min:1',
            'poster' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048'
        ]);

        if ($request->hasFile('poster')) {
            if ($event->poster_path) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($event->poster_path);
            }
            $data['poster_path'] = $request->file('poster')->store('posters', 'public');
        }

        if (!Auth::user()->isSuperAdmin()) {
            $data['is_approved'] = false;
        }

        $event->update($data);

        $message = Auth::user()->isSuperAdmin()
            ? 'Rincian data event berhasil diperbarui.'
            : 'Perubahan disimpan. Event perlu disetujui ulang oleh SuperAdmin.';

        return redirect()->route('admin.events.index')->with('success', $message);
    }

    public function destroy(Event $event)
    {
        $this->authorizeAccess($event);

        if ($event->poster_path) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($event->poster_path);
        }
        $event->delete();
        return redirect()->route('admin.events.index')->with('success', 'Data event berhasil dihapus secara permanen.');
    }

    public function approve(Event $event)
    {
        if (!Auth::user()->isSuperAdmin()) {
            abort(403, 'Hanya SuperAdmin yang dapat menyetujui event.');
        }

        $event->update(['is_approved' => true]);

        return redirect()->route('admin.events.index')->with('success', 'Event "' . $event->title . '" telah disetujui dan dipublikasikan.');
    }

    private function authorizeAccess(Event $event)
    {
        $user = Auth::user();
        if (!$user->isSuperAdmin() && $event->organization_id !== $user->organization_id) {
            abort(403, 'Anda tidak memiliki akses ke event ini.');
        }
    }
}
