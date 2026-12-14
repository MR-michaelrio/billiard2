<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Skema aplikasi POS billiard, direkonstruksi dari App\Models\* dan
 * pemakaian kolom di App\Http\Controllers\*.
 */
return new class extends Migration
{
    public function up(): void
    {
        // Kolom role untuk users (dipakai AuthController saat register/login)
        if (!Schema::hasColumn('users', 'role')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('role')->nullable()->after('password');
            });
        }

        // Meja billiard (App\Models\Meja -> meja_bl)
        Schema::create('meja_bl', function (Blueprint $table) {
            $table->id();
            $table->integer('nomor')->nullable();
            $table->timestamps();
        });

        // Member (App\Models\Member -> member), PK string id_member
        Schema::create('member', function (Blueprint $table) {
            $table->string('id_member')->primary();
            $table->string('nama')->nullable();
            $table->string('no_telp')->nullable();
            $table->string('alamat')->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->date('mulai_member')->nullable();
            $table->date('akhir_member')->nullable();
            $table->timestamps();
        });

        // Non member (App\Models\NonMember -> non_member), id di-set manual
        Schema::create('non_member', function (Blueprint $table) {
            $table->unsignedBigInteger('id')->primary();
            $table->string('nama')->nullable();
            $table->string('no_telp')->nullable();
            $table->timestamps();
        });

        // Produk / menu cafe (App\Models\Produk -> produk), PK string id_produk
        Schema::create('produk', function (Blueprint $table) {
            $table->string('id_produk')->primary();
            $table->string('nama_produk')->nullable();
            $table->decimal('harga', 15, 2)->default(0);
            $table->integer('qty')->default(0);
            $table->timestamps();
        });

        // Harga rental (App\Models\HargaRental -> harga_rental), tanpa timestamps
        Schema::create('harga_rental', function (Blueprint $table) {
            $table->id();
            $table->decimal('harga', 15, 2)->default(0);
            $table->string('jenis')->nullable();
        });

        // Paket harga (App\Models\Paket -> paket), PK id_paket
        Schema::create('paket', function (Blueprint $table) {
            $table->id('id_paket');
            $table->string('jam')->nullable();
            $table->decimal('harga', 15, 2)->default(0);
            $table->timestamps();
        });

        // Order cafe (App\Models\Order -> orders)
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('id_table')->nullable();
            $table->string('status')->nullable();
            $table->timestamps();
        });

        // Item order (App\Models\OrderItem -> order_items)
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('order_id')->nullable();
            $table->string('product_name')->nullable();
            $table->integer('quantity')->default(0);
            $table->decimal('price', 15, 2)->default(0);
            $table->string('metode')->nullable();
            $table->timestamps();
        });

        // Invoice gabungan per meja (App\Models\Invoice -> invoice)
        Schema::create('invoice', function (Blueprint $table) {
            $table->id();
            $table->string('id_player')->nullable();
            $table->string('id_rental')->nullable();
            $table->string('id_belanja')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->decimal('harga_table', 15, 2)->default(0);
            $table->decimal('harga_cafe', 15, 2)->default(0);
            $table->timestamps();
        });

        // Rental berjalan (App\Models\Rental -> rental)
        Schema::create('rental', function (Blueprint $table) {
            $table->id();
            $table->string('id_player')->nullable();
            $table->string('lama_waktu')->nullable();
            $table->dateTime('waktu_mulai')->nullable();
            $table->dateTime('waktu_akhir')->nullable();
            $table->integer('no_meja')->nullable();
            $table->string('status')->nullable();
            $table->timestamps();
        });

        // Riwayat rental yang sudah dibayar (App\Models\RentalInvoice -> rental_invoice)
        Schema::create('rental_invoice', function (Blueprint $table) {
            $table->id();
            $table->string('id_rental')->nullable();
            $table->string('lama_waktu')->nullable();
            $table->dateTime('waktu_mulai')->nullable();
            $table->dateTime('waktu_akhir')->nullable();
            $table->integer('no_meja')->nullable();
            $table->string('metode')->nullable();
            $table->integer('diskon')->default(0);
            $table->decimal('harga', 15, 2)->default(0);
            $table->timestamps();
        });

        // Keranjang sementara (App\Models\Cart -> cart)
        Schema::create('cart', function (Blueprint $table) {
            $table->id();
            $table->string('id_produk')->nullable();
            $table->integer('no_meja')->nullable();
            $table->integer('qty')->default(0);
            $table->timestamps();
        });

        // Reservasi meja (App\Models\Reservasimeja -> reservasi_meja)
        Schema::create('reservasi_meja', function (Blueprint $table) {
            $table->id();
            $table->string('nama')->nullable();
            $table->string('no_telp')->nullable();
            $table->string('lama_waktu')->nullable();
            $table->dateTime('tanggal_main')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservasi_meja');
        Schema::dropIfExists('cart');
        Schema::dropIfExists('rental_invoice');
        Schema::dropIfExists('rental');
        Schema::dropIfExists('invoice');
        Schema::dropIfExists('order_items');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('paket');
        Schema::dropIfExists('harga_rental');
        Schema::dropIfExists('produk');
        Schema::dropIfExists('non_member');
        Schema::dropIfExists('member');
        Schema::dropIfExists('meja_bl');

        if (Schema::hasColumn('users', 'role')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropColumn('role');
            });
        }
    }
};
