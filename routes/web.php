<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    demoController,
    InventoryController,
    saleInventoryController,
    TemplateController,
    LaborController,
    LaborExpenseController,
    OrderController,
    ProductController,
    ExpenseController,
    DashboardController,
    BranchController,
    UserController,
    StockController,
    BillingController,
    BorrowAmountController,

};
use App\Http\Controllers\Auth\CustomLoginController;

//
// 🔐 AUTH ROUTES (Login/Logout)
//
Route::get('/login', [CustomLoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [CustomLoginController::class, 'login']);
Route::post('/logout', [CustomLoginController::class, 'logout'])->name('logout');

//
// 🔐 AUTHENTICATED ROUTES (Admin + Branch)
//
Route::middleware(['auth'])->group(function () {

    // 🏠 Default redirect
    Route::get('/', fn () => redirect()->route('dashboard.summary'));
    Route::get('/dashboard/branch-summary', [App\Http\Controllers\DashboardController::class, 'branchSummary'])
    ->name('dashboard.branchSummary');
    // 📊 Dashboard Summary
    Route::get('/dashboard-summary', [DashboardController::class, 'summary'])->name('dashboard.summary');

    // 📦 Inventory CRUD
    Route::get('/inventory', [InventoryController::class, 'index'])->name('inventory.index');
    Route::get('/inventory/create', [InventoryController::class, 'create'])->name('inventory.create');
    Route::post('/inventory', [InventoryController::class, 'store'])->name('inventory.store');
    Route::get('/inventory/{inventory}/edit', [InventoryController::class, 'edit'])->name('inventory.edit');
    Route::put('/inventory/{inventory}', [InventoryController::class, 'update'])->name('inventory.update');
    Route::delete('/inventory/{inventory}', [InventoryController::class, 'destroy'])->name('inventory.destroy');
    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::put('/products/{products}', [ProductController::class, 'update'])->name('products.update');

    Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    Route::get('/products/{products}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::delete('/products/{products}', [ProductController::class, 'destroy'])->name('products.destroy');

    // 💰 Sale Inventory CRUD
    Route::get('/sale-inventory', [SaleInventoryController::class, 'index'])->name('sale_inventory.index');
    Route::get('/sale-inventory/create', [SaleInventoryController::class, 'create'])->name('sale_inventory.create');
    Route::post('/sale-inventory', [SaleInventoryController::class, 'store'])->name('sale_inventory.store');
    Route::get('/sale-inventory/{sale_inventory}/edit', [SaleInventoryController::class, 'edit'])->name('sale_inventory.edit');
    Route::put('/sale-inventory/{sale_inventory}', [SaleInventoryController::class, 'update'])->name('sale_inventory.update');
    Route::delete('/sale-inventory/{sale_inventory}', [SaleInventoryController::class, 'destroy'])->name('sale_inventory.destroy');

    // 👕 Orders
        Route::get('/orders/customers', [OrderController::class, 'customers'])->name('orders.customers');

    Route::get('/orders/list', [OrderController::class, 'orderList'])->name('orders.list');

    Route::post('/orders/clear-makhrooz', [OrderController::class, 'clearMakhrooz'])->name('orders.clearMakhrooz');


    Route::get('/orders/pdf/{id}', [App\Http\Controllers\OrderController::class, 'downloadPdf'])->name('orders.download.pdf');
    Route::post('/fetch-customer-makhrooz', [OrderController::class, 'fetchCustomerMakhrooz']);

    Route::get('/orders/delivered', [OrderController::class, 'delivered'])->name('orders.delivered');
    Route::get('/orders/makhrooz', [OrderController::class, 'makhrooz'])->name('orders.makhrooz');
    Route::patch('/orders/{order}/status', [OrderController::class, 'updateStatusI'])->name('orders.updateStatusI');
    Route::put('/orders/edit-update/{order}', [OrderController::class, 'editUpdate'])->name('orders.editUpdate');

    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/create', [OrderController::class, 'create'])->name('orders.create');
    Route::post('/orders/store', [OrderController::class, 'store'])->name('orders.store');
    Route::get('/orders/completed', [OrderController::class, 'completedOrders'])->name('orders.completed');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::get('/orders/{order}/edit', [OrderController::class, 'edit'])->name('orders.edit');
    Route::put('/orders/{order}', [OrderController::class, 'update'])->name('orders.update');
    Route::delete('/orders/{order}', [OrderController::class, 'destroy'])->name('orders.destroy');
    Route::patch('/orders/{id}/status', [OrderController::class, 'updateStatus'])->name('orders.updateStatus');
    Route::patch('/orders/{order}/assign-labor', [OrderController::class, 'assignLabor'])->name('orders.assignLabor');
    Route::put('/assign-labor-update/{order}', [OrderController::class, 'assignLaborUpdate'])->name('orders.assignLaborUpdate');
    Route::get('/assigned-labors', [OrderController::class, 'assignedLabors'])->name('orders.assignedLabors');
    Route::post('/orders/fetch-customer', [OrderController::class, 'fetchCustomer'])->name('orders.fetchCustomer');




    // routes/web.php

Route::get('/billings', [BillingController::class, 'index'])->name('billings.index');
Route::post('/billings/store', [BillingController::class, 'store'])->name('billings.store');
Route::post('/billings/{id}/clear', [BillingController::class, 'clearPending'])->name('billings.clear');
Route::delete('/billings/{id}', [BillingController::class, 'destroy'])->name('billings.destroy');
Route::resource('billings', BillingController::class);

Route::post('billings/{id}/clear', [BillingController::class, 'clearPending'])->name('billings.clear');


// 1. Show all borrow records
Route::get('/borrow', [BorrowAmountController::class, 'index'])->name('borrow.index');

// 2. Store new borrow record
Route::post('/borrow/store', [BorrowAmountController::class, 'store'])->name('borrow.store');

// 3. Clear or partially clear pending amount
Route::post('/borrow/{id}/clear', [BorrowAmountController::class, 'clearPending'])->name('borrow.clear');

// 4. Show edit form
Route::get('/borrow/{id}/edit', [BorrowAmountController::class, 'edit'])->name('borrow.edit');

// 5. Update borrow record
Route::put('/borrow/{id}', [BorrowAmountController::class, 'update'])->name('borrow.update');

// 6. Delete borrow record
Route::delete('/borrow/{id}', [BorrowAmountController::class, 'destroy'])->name('borrow.delete');
// New page for delivered orders

    // 🧵 Labor + Labor Expenses
    Route::resource('/labors', LaborController::class);
    Route::get('/labor-expenses/create', [LaborExpenseController::class, 'create'])->name('labor_expenses.create');
    Route::post('/labor-expenses', [LaborExpenseController::class, 'store'])->name('labor_expenses.store');
    Route::get('/labor-expenses/report', [LaborExpenseController::class, 'report'])->name('labor_expenses.report');

    // 💸 General Expenses
    Route::get('/expenses', [ExpenseController::class, 'index'])->name('expenses.index');
    Route::get('/expenses/create', [ExpenseController::class, 'create'])->name('expenses.create');
    Route::post('/expenses', [ExpenseController::class, 'store'])->name('expenses.store');
    Route::get('/expenses/{expense}/edit', [ExpenseController::class, 'edit'])->name('expenses.edit');

    Route::put('/expenses/{expense}', [ExpenseController::class, 'update'])->name('expenses.update');

    Route::delete('/expenses/{expense}', [ExpenseController::class, 'destroy'])->name('expenses.destroy');

    // 📦 Stock (optional)
    Route::get('/stock', [StockController::class, 'index'])->name('stock.index');

    // 🔧 Demo & Template (optional)
    Route::get('/demo', [demoController::class, 'index'])->name('demo.index');
    Route::get('/demo/create', [demoController::class, 'create'])->name('demo.create');
    Route::post('/demo', [demoController::class, 'store'])->name('demo.store');
    Route::get('/demo/{demo}/edit', [demoController::class, 'edit'])->name('demo.edit');
    Route::put('/demo/{demo}/update', [demoController::class, 'update'])->name('demo.update');
    Route::delete('/demo/{demo}/destroy', [demoController::class, 'destroy'])->name('demo.destroy');
    Route::get('/d', [TemplateController::class, 'index'])->name('template.index');
    Route::resource('/users', UserController::class);      // Manage users (branch managers)
    Route::resource('/branches', BranchController::class); // Optional: extra branch features
});

//
// 👑 ADMIN-ONLY ROUTES
//
Route::middleware(['auth', 'is_admin'])->group(function () {

});


