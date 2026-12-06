<?php
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

// ---------- Public website ----------
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/products', [PageController::class, 'products'])->name('products');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');

// ---------- Login ----------
Route::middleware('guest')->group(function () {
    Route::get('/admin/login',  fn () => app(AuthController::class)->showLogin('admin'))->name('admin.login');
    Route::post('/admin/login', [AuthController::class, 'adminLogin']);
    Route::get('/driver/login',  fn () => app(AuthController::class)->showLogin('driver'))->name('driver.login');
    Route::post('/driver/login', [AuthController::class, 'driverLogin']);
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ---------- Admin ----------
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/drivers', [AdminController::class, 'drivers'])->name('drivers');
    Route::post('/drivers', [AdminController::class, 'storeDriver'])->name('drivers.store');
    Route::delete('/drivers/{user}', [AdminController::class, 'destroyDriver'])->name('drivers.destroy');
    Route::delete('/chalans/{chalan}', [AdminController::class, 'destroyChalan'])->name('chalans.destroy');
});

// ---------- Driver ----------
Route::middleware(['auth', 'role:driver'])->prefix('driver')->name('driver.')->group(function () {
    Route::get('/dashboard', [DriverController::class, 'dashboard'])->name('dashboard');
    Route::post('/chalan', [DriverController::class, 'store'])->name('chalan.store');
});


Route::put('/drivers/{driver}/password', [AdminController::class, 'updateDriverPassword'])
    ->name('admin.drivers.password');
