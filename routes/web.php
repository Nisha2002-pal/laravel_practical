<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;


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

// Route::get('/', function () {
//     return view('welcome');
// });



// Registration forms
Route::get('/', [AuthController::class, 'showCustomerRegister'])->name('register.customer');
Route::post('register/customer', [AuthController::class, 'register'])->name('register.customer.post')->defaults('role','customer');

Route::get('register/admin', [AuthController::class, 'showAdminRegister'])->name('register.admin');
Route::post('register/admin', [AuthController::class, 'register'])->name('register.admin.post')->defaults('role','admin');

// Verification
Route::get('verify', [AuthController::class, 'showVerificationForm'])->name('verification.form');
Route::post('verify', [AuthController::class, 'verifyCode'])->name('verification.post');

// Admin login
Route::get('admin/login', [AuthController::class, 'showAdminLogin'])->name('admin.login');
Route::post('admin/login', [AuthController::class, 'adminLogin'])->name('admin.login.post');

// Logout
Route::post('logout', [AuthController::class, 'logout'])->name('logout');

// Admin protected example (middleware for auth + role)
Route::middleware(['auth'])->group(function(){
    Route::get('/admin/dashboard', function(){
        $user = auth()->user();
        if (!$user->isAdmin()) {
            abort(403,'Forbidden');
        }
        return view('admin.dashboard');
    })->name('admin.dashboard');
});

