<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BilliardController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\HargaController;
use App\Http\Controllers\PaketController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\BackupController;

use App\Models\RentalInvoice;
use App\Models\Rental;
use App\Models\Order;
use App\Models\Member;
use App\Models\NonMember;

use Carbon\Carbon;

Route::group(['middleware' => 'guest'], function () {
    Route::get('/register', [AuthController::class, 'register'])->name('register');
    Route::post('/register', [AuthController::class, 'registerPost'])->name('register');
    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/login', [AuthController::class, 'loginPost'])->name('login');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/', function () {
        date_default_timezone_set('Asia/Jakarta');
        $todayDate = Carbon::today()->toDateString();
        $today_order = RentalInvoice::whereDate('waktu_mulai',$todayDate)->count();
        $member = Member::all()->count();
        $nonmember = NonMember::all()->count();

        // Pendapatan hari ini (invoice gabungan: meja + cafe)
        $revenueToday = (float) \App\Models\Invoice::whereDate('created_at',$todayDate)->sum('harga_table')
                      + (float) \App\Models\Invoice::whereDate('created_at',$todayDate)->sum('harga_cafe');

        // Pendapatan 7 hari terakhir
        $chartLabels = [];
        $chartData = [];
        for ($i = 6; $i >= 0; $i--) {
            $d = Carbon::today()->subDays($i);
            $sum = (float) \App\Models\Invoice::whereDate('created_at',$d->toDateString())->sum('harga_table')
                 + (float) \App\Models\Invoice::whereDate('created_at',$d->toDateString())->sum('harga_cafe');
            $chartLabels[] = $d->format('D');
            $chartData[]   = $sum;
        }

        // Komposisi pendapatan (meja vs produk)
        $sumTable = (float) \App\Models\Invoice::sum('harga_table');
        $sumCafe  = (float) \App\Models\Invoice::sum('harga_cafe');

        // Transaksi terbaru
        $recentTx = \App\Models\Invoice::latest()->limit(5)->get();

        return view('index', compact(
            'today_order','member','nonmember',
            'revenueToday','chartLabels','chartData','sumTable','sumCafe','recentTx'
        ));
    })->name("index");

    Route::post('/delete-item/{id}', [ProdukController::class, 'deleteitem'])->name('deleteitem');
    Route::get('/print-receipt/{id_rental}', [BilliardController::class, 'print'])->name('print.receipt');
    Route::get('/print-receiptrekap/{id_rental}', [BilliardController::class, 'printrekap'])->name('print.receiptrekap');

    Route::resource('bl', BilliardController::class);
   
    Route::get('bl/menu/{id}', [BilliardController::class, 'menu'])->name('bl.menu');
    // Sewa cepat: cari nama + langsung pilih paket (1 langkah)
    Route::get('bl/sewa/{id}', [BilliardController::class, 'sewa'])->name('bl.sewa');
    Route::post('bl/sewa/store', [BilliardController::class, 'storesewa'])->name('bl.storesewa');
    Route::get('bl/nonmember/{id}', [BilliardController::class, 'nonmember'])->name('bl.nonmember');
    Route::get('/print', [BilliardController::class, 'print']);

    //member
    Route::get('bl/menumember/{id}', [BilliardController::class, 'menumember'])->name('bl.menumember');
    Route::get('bl/memberlanjutan/{id}', [BilliardController::class, 'memberlanjutan'])->name('bl.memberlanjutan');
    Route::get('bl/memberperwaktu/{id}', [BilliardController::class, 'memberperwaktu'])->name('bl.memberperwaktu');
    Route::post('bl/member/post', [BilliardController::class, 'storemember'])->name('bl.storemember');
    Route::post('bl/member/post2', [BilliardController::class, 'storemember2'])->name('bl.storemember2');

    //non-member
    Route::get('bl/menunonmember/{id}', [BilliardController::class, 'menunonmember'])->name('bl.menunonmember');
    Route::get('bl/nonmemberlanjutan/{id}', [BilliardController::class, 'nonmemberlanjutan'])->name('bl.nonmemberlanjutan');
    Route::get('bl/nonmemberperwaktu/{id}', [BilliardController::class, 'nonmemberperwaktu'])->name('bl.nonmemberperwaktu');
    Route::post('bl/nonmember/post', [BilliardController::class, 'storenonmember'])->name('bl.storenonmember');
    Route::post('bl/nonmember/post2', [BilliardController::class, 'storenonmember2'])->name('bl.storenonmember2');
    Route::get('/tambahwaktu/{no_meja}', [BilliardController::class, 'tambahwaktu'])->name('bl.tambahwaktu');

    Route::get('/stop/{nomor_meja}', [BilliardController::class, 'stop'])->name('bl.stop');

    Route::post('bl/bayar/', [BilliardController::class, 'bayar'])->name('bl.bayar');

    Route::resource('produk', ProdukController::class);
    Route::get('pr/stok', [ProdukController::class, 'stok'])->name('pr.stok');

    Route::get('rekap-table', [BilliardController::class, 'rekaptable'])->name('rekap.table');
    // Route to show the token form and table
    Route::get('/rekaptable', [BilliardController::class, 'showRekapTablePage']);

    // Route to fetch the table data via AJAX
    Route::get('/rekaptable-data', [BilliardController::class, 'getRekapTableData']);

    Route::post('/orders', [OrderController::class, 'store'])->name('orders.store');
    Route::post('/orders2', [OrderController::class, 'store2'])->name('orders.store2');
    Route::post('/orders3', [OrderController::class, 'store3'])->name('orders.store3');
    Route::get('/strukorder/{order_id}/{invoice_id}', [OrderController::class, 'struk'])->name('print.strukorder');
    Route::post('/print-receipt-status', [BilliardController::class, 'status'])->name('print.status');

    Route::delete('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/rekap-order', [OrderController::class, 'rekap'])->name('rekap.order');
    Route::get('/detail-order/{id}', [OrderController::class, 'detailorder'])->name('rekap.detailorder');
    Route::get('/search-names', [BilliardController::class, 'searchNames'])->name('search.names');
    Route::get('/rekap-bulan', [BilliardController::class, "rekapbulan"])->name("rekap.bulan");
    Route::get('/rekap-detailbulan/{bulan}', [BilliardController::class, "rekapdetailbulan"])->name("rekap.detailbulan");

});

Route::middleware(['auth'])->group(function () {
    Route::get('invoice/rekap', [BilliardController::class, 'rekapinvoice'])->name('bl.rekap');
    Route::get('/laporan', [BilliardController::class, 'laporan'])->name('laporan.index');
    Route::get('/laporan/pdf', [BilliardController::class, 'laporanPdf'])->name('laporan.pdf');
    Route::get('invoice/showrekap/{id}', [BilliardController::class, 'showrekap'])->name('bl.showrekap');
    //member
    Route::resource('member', MemberController::class);

    //harga
    Route::resource('harga', HargaController::class);

    //paket
    Route::resource('paket', PaketController::class);

    //kelola akses menu user (hanya admin, dicek di controller)
    Route::get('/kelola-akses', [UserController::class, 'index'])->name('users.access');
    Route::post('/kelola-akses', [UserController::class, 'store'])->name('users.store');
    Route::put('/kelola-akses/{id}', [UserController::class, 'update'])->name('users.access.update');

    //kelola role (hanya admin, dicek di controller)
    Route::get('/role', [RoleController::class, 'index'])->name('roles.index');
    Route::post('/role', [RoleController::class, 'store'])->name('roles.store');
    Route::delete('/role/{id}', [RoleController::class, 'destroy'])->name('roles.destroy');

    //pengaturan umum (hanya admin, dicek di controller)
    Route::get('/pengaturan', [SettingController::class, 'index'])->name('settings.index');
    Route::put('/pengaturan', [SettingController::class, 'update'])->name('settings.update');

    //backup & restore data (hanya admin, dicek di controller)
    Route::get('/pengaturan/backup', [BackupController::class, 'backup'])->name('settings.backup');
    Route::post('/pengaturan/restore', [BackupController::class, 'restore'])->name('settings.restore');
});
