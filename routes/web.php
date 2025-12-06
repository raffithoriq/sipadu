<?php

use App\Http\Controllers\Admin\{
    AdminBorrowController,
    DashboardController,
    CategoryController,
    PermissionController,
    SupplierController,
    ProductController,
    RoleController,
    StockController,
    TransactionController,
    UserController,
    OrderController,
    ReportController,
    SettingController
};
use App\Http\Controllers\Customer\{
    BorrowController,
    DashboardController as CustomerDashboardController,
    BorrowPermintaanController,
    RequestController,
};
use App\Http\Controllers\{
    LandingController,
    ProductController as LandingProductController,
    CartController,
    TransactionController as LandingTransactionController,
    CategoryController as LandingCategoryController
};
use Illuminate\Support\Facades\Route;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use App\Exports\BarangKeluarExport;
use Laravel\Fortify\Http\Controllers\AuthenticatedSessionController;
use Maatwebsite\Excel\Facades\Excel;

Route::get('/', LandingController::class)->name('landing');

Route::resource('user', \App\Http\Controllers\Admin\UserController::class)->names('admin.user');

Route::delete('admin/user/{user}', [UserController::class, 'destroy'])->name('admin.user.destroy');

Route::controller(LandingCategoryController::class)->as('category.')->group(function () {
    Route::get('/category', 'index')->name('index');
    Route::get('/category/{slug}', 'show')->name('show');
});

Route::controller(LandingProductController::class)->as('product.')->group(function () {
    Route::get('/product', 'index')->name('index');
    Route::get('/product/{slug}', 'show')->name('show');
});

Route::controller(CartController::class)->middleware(['permission:create-transaction', 'auth'])->group(function () {
    Route::get('/cart', 'index')->name('cart.index');
    Route::post('/cart/{product:slug}', 'store')->name('cart.store');
    Route::delete('/cart/destroy/{cart:id}', 'destroy')->name('cart.destroy');
    Route::put('/cart/update/{cart:id}', 'update')->name('cart.update');
    Route::post('/cart/order/{product:slug}', 'order')->name('cart.order');
});

Route::post('/transaction', [LandingTransactionController::class, 'store'])
    ->middleware(['permission:create-transaction', 'auth'])->name('transaction.store');

Route::group(['prefix' => 'admin', 'as' => 'admin.', 'middleware' => ['auth', 'role:Admin|Super Admin']], function () {
    Route::get('/dashboard', DashboardController::class, 'index')
        ->name('dashboard')
        ->middleware('permission:index-dashboard');

    Route::resource('/category', CategoryController::class)
        ->except('show', 'create', 'edit')
        ->middleware('permission:index-category');

    // Route::resource('/supplier', SupplierController::class)
    //     ->except('show', 'create', 'edit')
    //     ->middleware('permission:index-supplier');



    Route::resource('/product', ProductController::class)
        ->except('show')
        ->middleware('permission:index-product');

    Route::resource('/stock', StockController::class)
        ->only('index', 'update')
        ->middleware('permission:index-stock');

    Route::resource('/order', OrderController::class)
        ->middleware('permission:index-order');

    Route::resource('/user', UserController::class)
        ->middleware('permission:index-user');

    Route::resource('/role', RoleController::class)
        ->middleware('permission:index-role');

    Route::resource('/permission', PermissionController::class)
        ->except('show', 'create', 'edit')
        ->middleware('permission:index-permission');

    Route::controller(TransactionController::class)->group(function () {
        Route::get('/transaction/product', 'product')->name('transaction.product');
    });

    Route::controller(SettingController::class)->group(function () {
        Route::get('/setting', 'index')->name('setting.index');
        Route::put('/setting/update/{user}', 'update')->name('setting.update');
    });
});

Route::post('/borrow/{product:slug}', [App\Http\Controllers\Customer\BorrowController::class, 'store'])->name('borrow.store');
Route::post('/request/{product:slug}', [App\Http\Controllers\Customer\RequestController::class, 'store'])->name('request.store');


Route::group(['prefix' => 'customer', 'as' => 'customer.', 'middleware' => ['auth', 'role:Customer']], function () {
    Route::get('/dashboard', CustomerDashboardController::class)->name('dashboard');
});

Route::get('/redirect-after-login', function () {
    /** @var User $user */
    $user = Auth::user();

    if ($user && ($user->hasRole('Admin') || $user->hasRole('Super Admin'))) {
        return redirect()->route('admin.dashboard');
    }

    if ($user && $user->hasRole('Customer')) {
        return redirect()->route('customer.dashboard');
    }

    return redirect()->route('landing');
});

Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login');

Route::post('/transactions/{id}/take', [TransactionController::class, 'takeProduct'])->name('transactions.take');

Route::get('export-barang-keluar', function () {
    return Excel::download(new BarangKeluarExport, 'barang_keluar.xlsx');
});

Route::middleware('auth')->group(function () {

    // halaman list peminjaman
    // Route::get('/borrow', [\App\Http\Controllers\Customer\BorrowController::class, 'index'])->name('borrow.index');
    Route::get('/borrow/form/{product:slug}', [BorrowController::class, 'form'])->name('borrow.form');
    Route::post('/borrow/{product:slug}', [BorrowController::class, 'store'])->name('borrow.store');



    Route::get('/admin/borrow', [AdminBorrowController::class, 'index'])->name('admin.borrow.index');
    Route::patch('/admin/borrow/{borrowing}/approve', [AdminBorrowController::class, 'approve'])->name('admin.borrow.approve');
    Route::patch('/admin/borrow/{borrowing}/reject', [AdminBorrowController::class, 'reject'])->name('admin.borrow.reject');

    Route::get('/admin/borrow', [AdminBorrowController::class, 'index'])->name('admin.borrow.index');



    // halaman list permintaan
    Route::get('/request', [\App\Http\Controllers\Customer\RequestController::class, 'index'])->name('request.index');

    Route::get('/borrow/FromPermintaan/{product:slug}', [BorrowPermintaanController::class, 'form'])->name('borrow.FromPermintaan');
    Route::post('/borrow/FromPermintaan/{product:slug}', [BorrowPermintaanController::class, 'store'])->name('borrow.FromPermintaan.store');

    // request routes
    Route::get('customer/request', [RequestController::class, 'index'])->name('customer.request');
    // Route::post('/request/{product:slug}', [RequestController::class, 'store'])->name('request.store');
});
