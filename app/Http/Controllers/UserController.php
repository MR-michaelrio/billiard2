<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    /**
     * Pastikan hanya admin yang boleh mengakses pengelolaan akses menu.
     */
    private function pastikanAdmin(): void
    {
        abort_unless(Auth::check() && Auth::user()->role === 'admin', 403, 'Hanya admin yang boleh mengakses halaman ini.');
    }

    /**
     * Daftar user + pengaturan akses menu masing-masing.
     */
    public function index()
    {
        $this->pastikanAdmin();

        $users = User::orderBy('name')->get();
        $menus = config('menu.items', []);
        $roles = Role::orderBy('name')->get();

        return view('admin.menu-access', compact('users', 'menus', 'roles'));
    }

    /**
     * Tambah user baru (akun login).
     */
    public function store(Request $request)
    {
        $this->pastikanAdmin();

        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'role'     => 'required|string|exists:roles,name',
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'password' => $request->password, // otomatis di-hash oleh cast 'hashed' di model User
            'role'     => $request->role,
            // menu_access dibiarkan null => default boleh lihat semua menu
        ]);

        return redirect()->route('users.access')->with('success', 'User ' . $request->name . ' berhasil ditambahkan.');
    }

    /**
     * Simpan akses menu untuk satu user.
     */
    public function update(Request $request, $id)
    {
        $this->pastikanAdmin();

        $user = User::findOrFail($id);
        $validKeys = array_keys(config('menu.items', []));

        // Ambil hanya key menu yang valid dari centang form
        $selected = array_values(array_intersect($request->input('menus', []), $validKeys));

        $user->menu_access = $selected; // array (boleh kosong = tidak ada menu operasional)
        $user->save();

        return redirect()->route('users.access')->with('success', 'Akses menu untuk ' . $user->name . ' berhasil disimpan.');
    }
}
