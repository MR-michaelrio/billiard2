<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Backup & Restore data berbasis JSON.
 *
 * Portabel lintas database (SQLite untuk tablet offline maupun MySQL untuk
 * server/website): seluruh data bisnis diekspor ke satu berkas .json yang
 * bisa diunduh, lalu dipulihkan kembali dengan mengunggah berkas tersebut.
 */
class BackupController extends Controller
{
    /**
     * Tabel data bisnis yang ikut di-backup. Tabel runtime framework
     * (cache, sessions, jobs, migrations, dll.) sengaja TIDAK disertakan.
     */
    private const TABLES = [
        'users',
        'roles',
        'settings',
        'meja_bl',
        'member',
        'non_member',
        'produk',
        'harga_rental',
        'paket',
        'orders',
        'order_items',
        'invoice',
        'rental',
        'rental_invoice',
        'cart',
        'reservasi_meja',
    ];

    private function pastikanAdmin(): void
    {
        abort_unless(
            Auth::check() && Auth::user()->role === 'admin',
            403,
            'Hanya admin yang boleh mengakses fitur ini.'
        );
    }

    /**
     * Unduh seluruh data sebagai satu berkas JSON.
     */
    public function backup()
    {
        $this->pastikanAdmin();

        $data = [];
        foreach (self::TABLES as $table) {
            if (Schema::hasTable($table)) {
                $data[$table] = DB::table($table)->get()->map(fn ($row) => (array) $row)->all();
            }
        }

        $payload = [
            'app'        => 'billiard-pos',
            'version'    => 1,
            'created_at' => Carbon::now()->toIso8601String(),
            'driver'     => DB::connection()->getDriverName(),
            'tables'     => $data,
        ];

        $json = json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $filename = 'billiard-backup-' . Carbon::now()->format('Ymd-His') . '.json';

        return response($json, 200, [
            'Content-Type'        => 'application/json',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    /**
     * Pulihkan data dari berkas JSON hasil backup.
     * Seluruh proses dibungkus transaksi: bila ada kegagalan, tidak ada
     * perubahan yang tersimpan (data lama tetap utuh).
     */
    public function restore(Request $request)
    {
        $this->pastikanAdmin();

        $request->validate([
            'file' => 'required|file|mimetypes:application/json,text/plain|max:51200', // maks 50 MB
        ]);

        $raw = file_get_contents($request->file('file')->getRealPath());
        $parsed = json_decode($raw, true);

        if (!is_array($parsed) || ($parsed['app'] ?? null) !== 'billiard-pos' || !isset($parsed['tables']) || !is_array($parsed['tables'])) {
            return back()->withErrors(['file' => 'Berkas backup tidak valid atau bukan backup aplikasi ini.']);
        }

        $tables = $parsed['tables'];

        try {
            DB::transaction(function () use ($tables) {
                $this->toggleForeignKeys(false);

                foreach (self::TABLES as $table) {
                    if (!array_key_exists($table, $tables) || !Schema::hasTable($table)) {
                        continue;
                    }

                    DB::table($table)->delete(); // kosongkan tabel (aman lintas driver)

                    $rows = $tables[$table];
                    foreach (array_chunk($rows, 200) as $chunk) {
                        if (!empty($chunk)) {
                            DB::table($table)->insert($chunk);
                        }
                    }
                }

                $this->toggleForeignKeys(true);
            });
        } catch (\Throwable $e) {
            \Log::error('Restore gagal: ' . $e->getMessage());
            return back()->withErrors(['file' => 'Gagal memulihkan data: ' . $e->getMessage()]);
        }

        return redirect()->route('settings.index')->with('success', 'Data berhasil dipulihkan dari backup.');
    }

    /**
     * Nyalakan/matikan pengecekan foreign key sesuai driver aktif.
     */
    private function toggleForeignKeys(bool $on): void
    {
        $driver = DB::connection()->getDriverName();

        try {
            if ($driver === 'sqlite') {
                DB::statement('PRAGMA foreign_keys = ' . ($on ? 'ON' : 'OFF'));
            } elseif ($driver === 'mysql' || $driver === 'mariadb') {
                DB::statement('SET FOREIGN_KEY_CHECKS=' . ($on ? '1' : '0'));
            }
        } catch (\Throwable $e) {
            // abaikan bila driver tidak mendukung
        }
    }
}
