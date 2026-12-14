<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class RoleController extends Controller
{
    private function pastikanAdmin(): void
    {
        abort_unless(Auth::check() && Auth::user()->role === 'admin', 403, 'Hanya admin yang boleh mengakses halaman ini.');
    }

    public function index()
    {
        $this->pastikanAdmin();

        $roles = Role::orderBy('name')->get();

        return view('admin.roles', compact('roles'));
    }

    public function store(Request $request)
    {
        $this->pastikanAdmin();

        $request->validate([
            'name' => 'required|string|max:50|unique:roles,name',
        ]);

        Role::create(['name' => $request->name]);

        return redirect()->route('roles.index')->with('success', 'Role "' . $request->name . '" berhasil ditambahkan.');
    }

    public function destroy($id)
    {
        $this->pastikanAdmin();

        $role = Role::findOrFail($id);

        // Lindungi role 'admin' dan role yang masih dipakai user.
        if ($role->name === 'admin') {
            return redirect()->route('roles.index')->with('error', 'Role "admin" tidak boleh dihapus.');
        }

        if (User::where('role', $role->name)->exists()) {
            return redirect()->route('roles.index')->with('error', 'Role "' . $role->name . '" masih dipakai user, tidak bisa dihapus.');
        }

        $role->delete();

        return redirect()->route('roles.index')->with('success', 'Role berhasil dihapus.');
    }
}
