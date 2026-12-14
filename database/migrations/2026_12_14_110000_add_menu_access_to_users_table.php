<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('users', 'menu_access')) {
            Schema::table('users', function (Blueprint $table) {
                // null = boleh lihat semua menu (default), array = daftar key menu yang diizinkan
                $table->json('menu_access')->nullable()->after('role');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('users', 'menu_access')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('menu_access');
            });
        }
    }
};
