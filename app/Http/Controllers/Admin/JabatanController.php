<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jabatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JabatanController extends Controller
{
    private function baseQuery()
    {
        $user = Auth::user();
        if ($user->isSuperAdmin()) {
            return Jabatan::with('organization');
        }
        return Jabatan::where('organization_id', $user->organization_id);
    }

    public function index(Request $request)
    {
        $search = $request->get('search');

        $jabatans = $this->baseQuery()
            ->when($search, fn($q, $s) => $q->where('name', 'LIKE', "%{$s}%"))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.jabatan.index', compact('jabatans'));
    }

    public function create()
    {
        return view('admin.jabatan.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100|unique:jabatans,name',
        ]);

        $data['created_by'] = Auth::user()->name;
        $data['organization_id'] = Auth::user()->isSuperAdmin()
            ? $request->organization_id
            : Auth::user()->organization_id;

        Jabatan::create($data);

        return redirect()->route('admin.jabatan.index')->with('success', 'Jabatan berhasil ditambahkan.');
    }

    public function edit(Jabatan $jabatan)
    {
        $this->authorizeAccess($jabatan);
        return view('admin.jabatan.edit', compact('jabatan'));
    }

    public function update(Request $request, Jabatan $jabatan)
    {
        $this->authorizeAccess($jabatan);

        $data = $request->validate([
            'name' => 'required|string|max:100|unique:jabatans,name,' . $jabatan->id,
        ]);

        $data['updated_by'] = Auth::user()->name;

        $jabatan->update($data);

        return redirect()->route('admin.jabatan.index')->with('success', 'Jabatan berhasil diperbarui.');
    }

    public function destroy(Jabatan $jabatan)
    {
        $this->authorizeAccess($jabatan);
        $jabatan->delete();
        return redirect()->route('admin.jabatan.index')->with('success', 'Jabatan berhasil dihapus.');
    }

    private function authorizeAccess(Jabatan $jabatan)
    {
        $user = Auth::user();
        if (!$user->isSuperAdmin() && $jabatan->organization_id !== $user->organization_id) {
            abort(403);
        }
    }
}
