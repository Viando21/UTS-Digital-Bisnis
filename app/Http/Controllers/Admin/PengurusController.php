<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jabatan;
use App\Models\Pengurus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PengurusController extends Controller
{
    private function baseQuery()
    {
        $user = Auth::user();
        if ($user->isSuperAdmin()) {
            return Pengurus::with(['jabatan', 'organization']);
        }
        return Pengurus::with('jabatan')->where('organization_id', $user->organization_id);
    }

    public function index(Request $request)
    {
        $search = $request->get('search');

        $penguruses = $this->baseQuery()
            ->when($search, fn($q, $s) => $q->where('name', 'LIKE', "%{$s}%"))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.pengurus.index', compact('penguruses'));
    }

    public function create()
    {
        $user = Auth::user();
        $jabatans = $user->isSuperAdmin()
            ? Jabatan::all()
            : Jabatan::where('organization_id', $user->organization_id)->get();
        return view('admin.pengurus.create', compact('jabatans'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'jabatan_id' => 'required|exists:jabatans,id',
            'name' => 'required|string|max:100',
            'description' => 'nullable|string|max:255',
            'salary' => 'required|numeric|min:0',
        ]);

        $data['created_by'] = Auth::user()->name;
        $data['organization_id'] = Auth::user()->isSuperAdmin()
            ? $request->organization_id
            : Auth::user()->organization_id;

        Pengurus::create($data);

        return redirect()->route('admin.pengurus.index')->with('success', 'Pengurus berhasil ditambahkan.');
    }

    public function edit(Pengurus $penguru)
    {
        $this->authorizeAccess($penguru);

        $user = Auth::user();
        $jabatans = $user->isSuperAdmin()
            ? Jabatan::all()
            : Jabatan::where('organization_id', $user->organization_id)->get();

        return view('admin.pengurus.edit', compact('penguru', 'jabatans'));
    }

    public function update(Request $request, Pengurus $penguru)
    {
        $this->authorizeAccess($penguru);

        $data = $request->validate([
            'jabatan_id' => 'required|exists:jabatans,id',
            'name' => 'required|string|max:100',
            'description' => 'nullable|string|max:255',
            'salary' => 'required|numeric|min:0',
        ]);

        $data['updated_by'] = Auth::user()->name;

        $penguru->update($data);

        return redirect()->route('admin.pengurus.index')->with('success', 'Pengurus berhasil diperbarui.');
    }

    public function destroy(Pengurus $penguru)
    {
        $this->authorizeAccess($penguru);
        $penguru->delete();
        return redirect()->route('admin.pengurus.index')->with('success', 'Pengurus berhasil dihapus.');
    }

    private function authorizeAccess(Pengurus $penguru)
    {
        $user = Auth::user();
        if (!$user->isSuperAdmin() && $penguru->organization_id !== $user->organization_id) {
            abort(403);
        }
    }
}
