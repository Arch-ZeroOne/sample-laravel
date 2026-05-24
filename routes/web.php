<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\ParkingSpaceController;
use App\Http\Controllers\RatesController;
use App\Http\Controllers\TicketsController;
use App\Http\Controllers\PaymentsController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserPageController;
use Illuminate\Support\Facades\Route;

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
});
Route::controller(VehicleController::class)->prefix("vehicles")->group(function () {
    Route::get("/index", 'index')->name("vehicles.index");
    Route::get('/list', 'list')->name("vehicles.list");
    Route::post('/', 'store')->name("vehicles.store");
    Route::get('/{id}', 'show')->name("vehicles.show");
    Route::put('/{id}', 'update')->name("vehicles.update");
    Route::delete('/{id}', 'destroy')->name("vehicles.destroy");
    Route::patch('/{id}/restore', 'restore')->name("vehicles.restore"); // new
});


Route::controller(ParkingSpaceController::class)->prefix("parking-slots")->group(function () {
    Route::get("/index", 'index')->name("parking-slots.index");
    Route::get('/list', 'list')->name("parking-slots.list");
    Route::post('/', 'store')->name("parking-slots.store");
    Route::get('/{id}', 'show')->name("parking-slots.show");
    Route::put('/{id}', 'update')->name("parking-slots.update");
    Route::put('/delete/{id}', 'destroy')->name("parking-slots.destroy");
    Route::put('/restore/{id}', 'restore')->name("parking-slots.restore"); // fixed
});

Route::controller(RatesController::class)->prefix('rates')->group(function () {
    Route::get('/index', 'index')->name('rates.index');
    Route::get('/list', 'list')->name('rates.list');
    Route::post('/', 'store')->name('rates.store');
    Route::get('/{id}', 'show')->name('rates.show');
    Route::put('/{id}', 'update')->name('rates.update');
    Route::put('/delete/{id}', 'destroy')->name('rates.destroy');
    Route::put('/restore/{id}', 'restore')->name('rates.restore'); // new
});


Route::controller(TicketsController::class)->prefix('tickets')->group(function () {
    Route::get('/index', 'index')->name('tickets.index');
    Route::get('/list', 'list')->name('tickets.list');
    Route::post('/', 'store')->name('tickets.store');
    Route::get('/{id}', 'show')->name('tickets.show');
    Route::put('/{id}', 'update')->name('tickets.update');
    Route::put('/delete/{id}', 'destroy')->name('tickets.destroy'); // cancel
});



Route::controller(PaymentsController::class)->prefix('payments')->group(function () {
    Route::get('/index', 'index')->name('payments.index');
    Route::get('/list', 'list')->name('payments.list');
    Route::post('/', 'store')->name('payments.store');
    Route::get('/{id}', 'show')->name('payments.show');
    Route::put('/{id}', 'update')->name('payments.update');
    Route::put('/delete/{id}', 'destroy')->name('payments.destroy'); // cancel
});


Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');





Route::middleware(['auth'])->prefix('user')->group(function () {
    Route::get('/', [UserPageController::class, 'index'])->name('user.page');

    // Vehicles
    Route::get('/vehicles', [UserPageController::class, 'vehiclesList']);
    Route::post('/vehicles', [UserPageController::class, 'storeVehicle']);
    Route::put('/vehicles/{id}', [UserPageController::class, 'updateVehicle']);
    Route::patch('/vehicles/{id}', [UserPageController::class, 'destroyVehicle']);   // soft delete

    // Slots
    Route::get('/slots/available', [UserPageController::class, 'availableSlots']);

    // Tickets
    Route::get('/tickets/active', [UserPageController::class, 'activeTickets']);
    Route::post('/tickets', [UserPageController::class, 'createTicket']);
    Route::post('/tickets/{id}/complete', [UserPageController::class, 'completeTicket']);

    // Payments
    Route::get('/payments', [UserPageController::class, 'paymentsList']);
    Route::get('/vehicles/{id}', [UserPageController::class, 'vehiclesShow']);
});
require __DIR__ . '/auth.php';
