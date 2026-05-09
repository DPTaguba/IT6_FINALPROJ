<?php

use App\Http\Controllers\CustomerController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\JobOrderController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\VehicleController;
use App\Models\Customer;
use App\Models\Employee;
use App\Models\Inventory;
use App\Models\JobOrder;
use App\Models\Payment;
use App\Models\Service;
use App\Models\Vehicle;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard', [
        'stats' => [
            'customers' => Customer::count(),
            'vehicles' => Vehicle::count(),
            'employees' => Employee::count(),
            'jobOrders' => JobOrder::count(),
            'services' => Service::count(),
            'inventoryItems' => Inventory::count(),
            'payments' => Payment::count(),
            'revenue' => Payment::sum('amount'),
        ],
        'recentJobOrders' => JobOrder::with(['customer', 'vehicle', 'employee', 'payment'])
            ->latest(JobOrder::dateColumn())
            ->take(5)
            ->get(),
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('customers', CustomerController::class);
    Route::resource('vehicles', VehicleController::class);
    Route::resource('services', ServiceController::class);
    Route::resource('employees', EmployeeController::class);
    Route::resource('inventory', InventoryController::class);
    Route::resource('job-orders', JobOrderController::class);
    Route::resource('payments', PaymentController::class);
    Route::get('/customers/{customer}/vehicles', [JobOrderController::class, 'vehicles'])->name('customers.vehicles');
    Route::redirect('/appointments', '/job-orders');
});

require __DIR__.'/auth.php';
