<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ResourceController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\AvailabilityController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\FieldController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UsersController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ResourceImageController;
use Illuminate\Support\Facades\Route as FacadesRoute;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/login', [AuthController::class, 'showLogin'])->name('auth.login.form');
Route::post('/login', [AuthController::class, 'login'])->name('auth.login');
Route::post('/logout', [AuthController::class, 'logout'])->name('auth.logout');
Route::get('/register', [AuthController::class, 'showRegister'])->name('auth.register');
Route::post('/register', [AuthController::class, 'register'])->name('auth.register.post');
Route::get('/forgot', [AuthController::class, 'showForgot'])->name('auth.forgot');
Route::post('/forgot', [AuthController::class, 'forgot'])->name('auth.forgot.post');

Route::get('/resource/{resource}', [ResourceController::class, 'show'])->name('resource.show');
Route::post('/resource/{resource}/book', [BookingController::class, 'store'])->name('booking.store');
Route::get('/booking/{booking}/confirmation', [BookingController::class, 'confirmation'])->name('booking.confirmation');
Route::get('/booking/history', [BookingController::class, 'history'])->name('booking.history');

Route::post('/role/set', function(\Illuminate\Http\Request $request){
    $role = $request->input('role','guest');
    session(['role'=>$role]);
    return back();
})->name('role.set');

Route::get('/calendar', [CalendarController::class, 'index'])->name('calendar.index');
Route::get('/payments', [PaymentController::class, 'index'])->middleware('role:admin,receptionist')->name('payments.index');
Route::put('/payments/{payment}/paid', [PaymentController::class, 'markPaid'])->middleware('role:admin,receptionist')->name('payments.markPaid');
Route::get('/availability', [AvailabilityController::class, 'index'])->name('availability.index');
Route::get('/clients', [ClientController::class, 'index'])->middleware('role:admin,receptionist')->name('clients.index');
Route::middleware('role:admin,receptionist')->group(function(){
    Route::resource('fields', FieldController::class)->parameters([
        'fields' => 'field'
    ]);
    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('/reports/reservations', [ReportController::class, 'reservations'])->name('reports.reservations');
    Route::get('/reports/incomes', [ReportController::class, 'incomes'])->name('reports.incomes');
    Route::get('/reports/popular', [ReportController::class, 'popular'])->name('reports.popular');
    Route::post('/resources/{resource}/image', [ResourceImageController::class, 'update'])->name('resource.image.update');
});

Route::middleware('role:admin')->group(function(){
    Route::resource('users', UsersController::class)->parameters([
        'users' => 'user'
    ]);
});
