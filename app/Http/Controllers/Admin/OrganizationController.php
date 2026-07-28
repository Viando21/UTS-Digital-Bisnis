<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Organization;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class OrganizationController extends Controller
{
    public function showRegisterForm()
    {
        return view('auth.register-organizer');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'organization_name' => 'required|string|max:255|unique:organizations,name',
            'organization_description' => 'nullable|string|max:500',
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'phone' => 'nullable|string|max:20',
        ]);

        $org = Organization::create([
            'name' => $data['organization_name'],
            'slug' => Str::slug($data['organization_name']),
            'description' => $data['organization_description'],
            'is_active' => false,
        ]);

        User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => bcrypt($data['password']),
            'phone' => $data['phone'],
            'role' => 'organizer',
            'organization_id' => $org->id,
        ]);

        return redirect()->route('login')
            ->with('success', 'Akun organizer berhasil dibuat. Silakan tunggu aktivasi oleh SuperAdmin.');
    }

    public function index()
    {
        if (!Auth::user()->isSuperAdmin()) {
            abort(403);
        }
        $organizations = Organization::withCount('users', 'events')->latest()->paginate(10);
        return view('admin.organizations.index', compact('organizations'));
    }

    public function create()
    {
        if (!Auth::user()->isSuperAdmin()) {
            abort(403);
        }
        return view('admin.organizations.create');
    }

    public function store(Request $request)
    {
        if (!Auth::user()->isSuperAdmin()) {
            abort(403);
        }
        $data = $request->validate([
            'name' => 'required|string|max:255|unique:organizations,name',
        ]);
        $data['slug'] = Str::slug($data['name']);
        $data['created_by'] = Auth::user()->name;
        $data['is_active'] = true;

        Organization::create($data);

        return redirect()->route('admin.organizations.index')
            ->with('success', 'Organisasi berhasil ditambahkan.');
    }

    public function edit(Organization $organization)
    {
        if (!Auth::user()->isSuperAdmin()) {
            abort(403);
        }
        return view('admin.organizations.edit', compact('organization'));
    }

    public function update(Request $request, Organization $organization)
    {
        if (!Auth::user()->isSuperAdmin()) {
            abort(403);
        }
        $data = $request->validate([
            'name' => 'required|string|max:255|unique:organizations,name,' . $organization->id,
            'description' => 'nullable|string|max:500',
            'is_active' => 'nullable|boolean',
        ]);
        $data['slug'] = Str::slug($data['name']);
        $data['updated_by'] = Auth::user()->name;
        $data['is_active'] = $request->has('is_active');

        $organization->update($data);

        return redirect()->route('admin.organizations.index')
            ->with('success', 'Organisasi berhasil diperbarui.');
    }

    public function destroy(Organization $organization)
    {
        if (!Auth::user()->isSuperAdmin()) {
            abort(403);
        }
        $organization->delete();
        return redirect()->route('admin.organizations.index')
            ->with('success', 'Organisasi berhasil dihapus.');
    }

    public function settings()
    {
        $organization = Auth::user()->organization;
        if (!$organization) {
            return redirect()->route('admin.register-organizer')
                ->with('error', 'Anda belum memiliki organisasi. Silakan daftarkan organisasi Anda terlebih dahulu.');
        }
        return view('admin.organizations.settings', compact('organization'));
    }

    public function updateSettings(Request $request)
    {
        $organization = Auth::user()->organization;
        if (!$organization) {
            return redirect()->route('admin.register-organizer')
                ->with('error', 'Anda belum memiliki organisasi. Silakan daftarkan organisasi Anda terlebih dahulu.');
        }

        $data = $request->validate([
            'name' => 'required|string|max:255|unique:organizations,name,' . $organization->id,
            'description' => 'nullable|string|max:1000',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        if ($request->hasFile('logo')) {
            if ($organization->logo_url) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($organization->logo_url);
            }
            $data['logo_url'] = $request->file('logo')->store('logos', 'public');
        }

        $data['updated_by'] = Auth::user()->name;

        $organization->update($data);

        return redirect()->route('admin.organization.settings')
            ->with('success', 'Pengaturan organisasi berhasil diperbarui.');
    }
}
