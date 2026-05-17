<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    DashboardController,
    SaleController,
    RefundController,
    StockLogController,
    ProductController,
    CategoryController,
    SupplierController,
    PurchaseController,
    UserController,
    ReportController
};

/*
|--------------------------------------------------------------------------
| PUBLIC (NO AUTH) – CUSTOMER DISPLAY APIs
|--------------------------------------------------------------------------
*/
Route::get('/api/customer-sale/{sale}', [SaleController::class, 'customerSaleApi']);
Route::get('/api/customer-live', [SaleController::class, 'customerLiveApi']);

/*
|--------------------------------------------------------------------------
| Redirect root
|--------------------------------------------------------------------------
*/
Route::get('/', fn () => redirect()->route('dashboard'));

/*
|--------------------------------------------------------------------------
| AUTHENTICATED USERS
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'check.status'])->group(function () {
    Route::get('/pos', [SaleController::class, 'create']);
});
Route::middleware('auth')->group(function () {

    /* Dashboard */
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    /* POS */
    Route::get('/pos', [SaleController::class, 'create'])
        ->name('pos.create');

    Route::post('/pos/add', [SaleController::class, 'addToCart'])
        ->name('pos.add');

    Route::post('/pos/scan', [SaleController::class, 'scan'])
        ->name('pos.scan');

    Route::post('/pos/qty/increase/{id}', [SaleController::class, 'increaseQty'])
        ->name('pos.qty.increase');

    Route::post('/pos/qty/decrease/{id}', [SaleController::class, 'decreaseQty'])
        ->name('pos.qty.decrease');

    Route::post('/pos/checkout', [SaleController::class, 'checkout'])
        ->name('pos.checkout');

    // safety redirect
    Route::get('/pos/checkout', fn () => redirect()->route('pos.create'));

    /* CUSTOMER DISPLAY (ONLY ONE) */
    Route::get('/pos/customer/{sale}', [SaleController::class, 'customerScreen'])
        ->name('pos.customer');

    /* Sales */
    Route::get('/sales', [SaleController::class, 'index'])
        ->name('sales.index');

    Route::get('/sales/{sale}/receipt', [SaleController::class, 'receipt'])
        ->name('sales.receipt');

    Route::post('/sales/{sale}/confirm', [SaleController::class, 'confirm'])
        ->name('sales.confirm');

    /* Refunds */
    Route::get('/refunds', [RefundController::class, 'create'])
        ->name('refunds.search');

    Route::post('/refunds/store', [RefundController::class, 'store'])
        ->name('refunds.store');

    /* Stock logs */
    Route::get('/stock-logs', [StockLogController::class, 'index'])
        ->name('stock.logs');

    Route::get('/stock-logs/in', [StockLogController::class, 'stockIn'])
        ->name('stock.logs.in');

    Route::get('/stock-logs/out', [StockLogController::class, 'stockOut'])
        ->name('stock.logs.out');
});

/*
|--------------------------------------------------------------------------
| ADMIN ONLY
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::resource('products', ProductController::class);
    Route::resource('categories', CategoryController::class);
    Route::resource('suppliers', SupplierController::class);

    Route::get('/purchase', [PurchaseController::class, 'index'])
        ->name('purchase.index');

    Route::get('/purchase/create', [PurchaseController::class, 'create'])
        ->name('purchase.create');

    Route::post('/purchase/store', [PurchaseController::class, 'store'])
    ->name('purchase.store');

    Route::resource('users', UserController::class)
        ->only(['index','create','store','edit','update','destroy']);

    Route::patch('/users/{user}/toggle-status',
        [UserController::class, 'toggleStatus'])
        ->name('users.toggleStatus');

    Route::get('/reports/profit', [ReportController::class, 'profit'])
        ->name('reports.profit');

    Route::get('/reports/daily', [ReportController::class, 'daily'])
        ->name('reports.daily');

    Route::get('/reports/monthly', [ReportController::class, 'monthly'])
        ->name('reports.monthly');

    Route::get('/reports/stock', [ReportController::class, 'stock'])
        ->name('reports.stock');

    Route::get('/reports/store-profit', [ReportController::class, 'storeProfit'])
        ->name('reports.store');
        Route::post('/sales/{sale}/confirm', [SaleController::class, 'confirm'])
    ->name('sales.confirm');
});
Route::middleware('auth')->group(function () {
Route::get('/refunds', [RefundController::class, 'create'])
    ->name('refunds.search');

Route::get('/refunds/show', [RefundController::class, 'show'])
    ->name('refunds.show');

Route::post('/refunds/store', [RefundController::class, 'store'])
    ->name('refunds.store');
});
Route::get('/heartbeat', function () {
    return response()->json(['ok' => true]);
})->middleware('auth');

require __DIR__.'/auth.php';