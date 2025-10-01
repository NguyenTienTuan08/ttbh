<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\LaptopController;
use App\Http\Controllers\WarrantyTicketController;
use App\Http\Controllers\RepairTicketController;
use App\Http\Controllers\Member\MemberController;
use App\Http\Controllers\Technician\TechnicianController;
use App\Http\Controllers\Customer\CustomerController;
use App\Http\Controllers\HomeController;

Route::get('/register', [RegisterController::class, 'create'])->name('register');
Route::post('/register', [RegisterController::class, 'store'])->name('register.store');

Route::get('/login', [LoginController::class, 'create'])->name('login');
Route::post('/login', [LoginController::class, 'store'])->name('login.store');
Route::get('/logout', [LoginController::class, 'logout'])->name('logout');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');


Route::get('/', [HomeController::class, 'index'])->name('home');
Route::prefix('admin')->group(function () {
    Route::get('/users', [UserController::class, 'index'])->name('admin.users.index');
    Route::post('/users/{id}/update-role', [UserController::class, 'updateRole'])->name('admin.users.updateRole');
    Route::post('/users/{id}/toggle-status', [UserController::class, 'toggleStatus'])->name('admin.users.toggleStatus');
    Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('admin.users.destroy');
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('users', UserController::class);
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('laptops', LaptopController::class);
});

Route::prefix('admin')->middleware('auth')->name('admin.')->group(function () {
    // Resource
    Route::resource('warranty_tickets', WarrantyTicketController::class);
    Route::resource('repair_tickets', RepairTicketController::class);

    // Warranty tickets
    Route::get('warranty_tickets/check/{service_tag}', [WarrantyTicketController::class, 'checkServiceTag'])
        ->name('warranty_tickets.check');
    Route::get('warranty_tickets/check-duplicate/{serviceTag}', [WarrantyTicketController::class, 'checkDuplicate'])
        ->name('warranty_tickets.checkDuplicate');

    // Repair tickets check ServiceTag
    Route::post('repair-tickets/check-service-tag', [RepairTicketController::class, 'checkServiceTag'])
        ->name('repair_tickets.check_service_tag');
});


//Member
Route::middleware(['auth'])->prefix('member')->name('member.')->group(function () {
    Route::get('/dashboard', [MemberController::class, 'dashboard'])->name('dashboard');
    Route::get('/service-tag', [MemberController::class, 'checkServiceTagForm'])->name('service_tag.form');
    Route::post('/service-tag/check', [MemberController::class, 'checkServiceTag'])->name('service_tag.check');


    Route::get('/warranty/create/{service_tag?}', [MemberController::class, 'createWarranty'])->name('warranty.create');
    Route::post('/warranty/store', [MemberController::class, 'storeWarranty'])->name('warranty.store');

    Route::get('/repair/create/{service_tag?}', [MemberController::class, 'createRepair'])->name('repair.create');
    Route::post('/repair/store', [MemberController::class, 'storeRepair'])->name('repair.store');

    Route::get('/warranty/{id}', [MemberController::class, 'showWarranty'])->name('warranty.show');
    Route::get('/repair/{id}', [MemberController::class, 'showRepair'])->name('repair.show');

    // Member Profile
    Route::get('/profile', [MemberController::class, 'profile'])->name('profile');
    Route::put('/profile/update', [MemberController::class, 'updateProfile'])->name('profile.update');
    Route::put('/profile/password', [MemberController::class, 'updatePassword'])->name('profile.password');

    Route::put('/repair/{id}/update-status', [MemberController::class, 'updateStatus'])
        ->name('repair.updateStatus');
    Route::put('/warranty/{id}/update-status', [MemberController::class, 'updateWarrantyStatus'])
        ->name('warranty.updateStatus');
});

Route::middleware(['auth'])->prefix('technician')->name('technician.')->group(function () {
    Route::get('/dashboard', [TechnicianController::class, 'dashboard'])
        ->name('dashboard');
    Route::get('/profile', [TechnicianController::class, 'profile'])->name('profile');
    Route::post('/profile', [TechnicianController::class, 'updateProfile'])->name('profile.update');

    Route::post('/profile/change-password', [TechnicianController::class, 'changePassword'])
        ->name('profile.changePassword');

    Route::get('/warranty/{id}', [TechnicianController::class, 'showWarranty'])
        ->name('warranty.show');
    Route::post('/warranty/{id}/status', [TechnicianController::class, 'updateWarrantyStatus'])->name('warranty.updateStatus');
    Route::get('/repair/{id}', [TechnicianController::class, 'showRepair'])
        ->name('repair.show');
    Route::post('/repair/{id}/status', [TechnicianController::class, 'updateRepairStatus'])->name('repair.updateStatus');
});

Route::middleware(['auth'])->prefix('customer')->name('customer.')->group(function () {
    Route::get('/dashboard', [CustomerController::class, 'dashboard'])->name('dashboard');
    Route::get('/check-service-tag', [CustomerController::class, 'checkServiceTag'])->name('checkServiceTag');
    Route::get('/profile', [App\Http\Controllers\Customer\CustomerController::class, 'index'])->name('profile');
    Route::post('/profile/update', [App\Http\Controllers\Customer\CustomerController::class, 'update'])->name('profile.update');
    Route::post('/profile/change-password', [App\Http\Controllers\Customer\CustomerController::class, 'changePassword'])->name('profile.changePassword');
    Route::get('warranty/{id}', [CustomerController::class, 'showWarranty'])->name('warranty.show');
    Route::get('repair/{id}', [CustomerController::class, 'showRepair'])->name('repair.show');
    // routes/web.php
    Route::post('/customer/repair/{id}/pay-cash', [CustomerController::class, 'payCash'])
        ->name('repair.payCash');
    Route::post('/customer/repair/{id}/pay-transfer', [CustomerController::class, 'payTransfer'])
        ->name('repair.payTransfer');
});
