<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\IspPackageController;
use App\Http\Controllers\IspSubscriptionController;
use App\Http\Controllers\InventorySiteController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\ExpenseCategoryController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\SaleController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\OpeningInventoryController;
use App\Http\Controllers\ReportController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // [مهم] این روت ها باید اینجا باشند
    
    // Customers
    Route::resource('customers', CustomerController::class);

    // ISP Packages (این روت گمشده بود)
    Route::resource('isp_packages', IspPackageController::class);

    // ISP Subscriptions
    Route::resource('isp_subscriptions', IspSubscriptionController::class);

    // Inventory Sites
    Route::resource('inventory_sites', InventorySiteController::class);

    // Accounts
    Route::resource('accounts', AccountController::class);

    // Expense Categories
    Route::resource('expense_categories', ExpenseCategoryController::class);

    // Transactions (Expenses)
    Route::resource('transactions', TransactionController::class);

    // Sales
    Route::resource('sales', SaleController::class);

    // Purchases
    Route::resource('purchases', PurchaseController::class);

    // Vendors
    Route::resource('vendors', VendorController::class);

    // Items
    Route::resource('items', ItemController::class);
    Route::post('opening_inventory', [OpeningInventoryController::class, 'store'])->name('opening_inventory.store');


    // Reports
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [ReportController::class, 'index'])->name('index');
        Route::get('/daily-summary', [ReportController::class, 'dailySummary'])->name('daily_summary');
        Route::get('/customer-debts', [ReportController::class, 'customerDebts'])->name('customer_debts');
        Route::get('/activated-packages', [ReportController::class, 'activatedPackages'])->name('activated_packages');
        Route::get('/cash-receipts', [ReportController::class, 'cashReceipts'])->name('cash_receipts');
        Route::get('/stock-status', [ReportController::class, 'stockStatus'])->name('stock_status');
        Route::get('/purchase-history', [ReportController::class, 'purchaseHistory'])->name('purchase_history');
        Route::get('/sale-history', [ReportController::class, 'saleHistory'])->name('sale_history');
        Route::get('/account-ledger', [ReportController::class, 'accountLedger'])->name('account_ledger');
    });

});

require __DIR__.'/auth.php';