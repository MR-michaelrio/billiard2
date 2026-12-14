<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Setting;
use App\Models\Meja;
use Illuminate\Support\Facades\Auth;

class SettingController extends Controller
{
    private function pastikanAdmin(): void
    {
        abort_unless(Auth::check() && Auth::user()->role === 'admin', 403, 'Hanya admin yang boleh mengakses halaman ini.');
    }

    public function index()
    {
        $this->pastikanAdmin();

        $appName = Setting::get('app_name', 'Billiard');
        $jumlahMeja = Meja::count();

        return view('admin.settings', compact('appName', 'jumlahMeja'));
    }

    public function update(Request $request)
    {
        $this->pastikanAdmin();

        $request->validate([
            'app_name'    => 'required|string|max:100',
            'jumlah_meja' => 'required|integer|min:1|max:100',
        ]);

        Setting::put('app_name', $request->app_name);

        // Sinkronkan jumlah meja: meja bernomor 1..jumlah harus ada,
        // yang bernomor lebih besar dihapus.
        $jumlah = (int) $request->jumlah_meja;
        Meja::where('nomor', '>', $jumlah)->delete();
        for ($i = 1; $i <= $jumlah; $i++) {
            Meja::firstOrCreate(['nomor' => $i]);
        }

        return redirect()->route('settings.index')->with('success', 'Pengaturan berhasil disimpan.');
    }
}
