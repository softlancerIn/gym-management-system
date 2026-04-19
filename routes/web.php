<?php

use App\Http\Controllers\Auth\LoginController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

// Public Admission Routes
Route::get('/join', [App\Http\Controllers\Admin\UserController::class, 'publicCreate'])->name('public.join');
Route::post('/join', [App\Http\Controllers\Admin\UserController::class, 'publicStore'])->name('public.store');
Route::get('/join/success', [App\Http\Controllers\Admin\UserController::class, 'publicSuccess'])->name('public.success');

// Auth Routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'memberLogin'])->name('member.login'); // Renamed for clarity
Route::get('/admin/login', [LoginController::class, 'showAdminLoginForm'])->name('admin.login');
Route::post('/admin/login', [LoginController::class, 'adminLogin']);
Route::post('/send-otp', [LoginController::class, 'sendOtp'])->name('otp.send');
Route::post('/verify-otp', [LoginController::class, 'verifyOtp'])->name('otp.verify');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Member Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.dashboard');
        }
        if (Auth::guard('member')->check()) {
            return redirect()->route('member.dashboard');
        }
        return redirect()->route('login');
    })->name('dashboard');
});

// Member Routes
Route::middleware(['auth:member'])->prefix('member')->name('member.')->middleware('subscription')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Member\MemberController::class, 'index'])->name('dashboard');
    Route::post('/punch', [App\Http\Controllers\Member\MemberController::class, 'punch'])->name('punch');
    Route::get('/history', [App\Http\Controllers\Member\MemberController::class, 'history'])->name('history');
    Route::get('/payments', [App\Http\Controllers\Member\MemberController::class, 'payments'])->name('payments');
    Route::get('/profile', [App\Http\Controllers\Member\MemberController::class, 'profile'])->name('profile');
    Route::get('/notifications', [App\Http\Controllers\Member\MemberController::class, 'notifications'])->name('notifications');
    Route::post('/save-fcm-token', [App\Http\Controllers\Member\MemberController::class, 'saveFcmToken'])->name('save_fcm');
});

// Admin Routes
Route::middleware(['auth:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\Admin\AdminController::class, 'index'])->name('dashboard');
    
    // Admin Profile
    Route::get('/profile', [App\Http\Controllers\Admin\AdminController::class, 'profile'])->name('profile');
    Route::post('/profile', [App\Http\Controllers\Admin\AdminController::class, 'updateProfile'])->name('profile.update');
    Route::post('/profile/password', [App\Http\Controllers\Admin\AdminController::class, 'updatePassword'])->name('profile.password');
    
    // User Management
    Route::get('users/export', [App\Http\Controllers\Admin\UserController::class, 'export'])->name('users.export');
    Route::post('users/import', [App\Http\Controllers\Admin\UserController::class, 'import'])->name('users.import');
    Route::get('users/template', [App\Http\Controllers\Admin\UserController::class, 'downloadTemplate'])->name('users.template');
    Route::resource('users', App\Http\Controllers\Admin\UserController::class);
    Route::post('users/{user}/renew', [App\Http\Controllers\Admin\UserController::class, 'renew'])->name('users.renew');
    Route::post('users/{user}/toggle-status', [App\Http\Controllers\Admin\UserController::class, 'toggleStatus'])->name('users.toggle-status');
    Route::get('attendance', [App\Http\Controllers\Admin\AttendanceController::class, 'index'])->name('attendance.index');
    Route::post('users/{user}/attendance', [App\Http\Controllers\Admin\AttendanceController::class, 'punch'])->name('users.attendance.punch');

    // Plan Management
    Route::resource('plans', App\Http\Controllers\Admin\PlanController::class);

    // Payments
    Route::get('payments', [App\Http\Controllers\Admin\PaymentController::class, 'index'])->name('payments.index');

    // QR Codes
    Route::get('/qr/admission', [App\Http\Controllers\Admin\AdminController::class, 'admissionQR'])->name('qr.admission');

    // Settings
    Route::get('/settings', [App\Http\Controllers\Admin\SettingController::class, 'index'])->name('settings.index');
    Route::post('/settings', [App\Http\Controllers\Admin\SettingController::class, 'update'])->name('settings.update');

    // Notifications
    Route::get('/notifications', [App\Http\Controllers\Admin\NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/send', [App\Http\Controllers\Admin\NotificationController::class, 'send'])->name('notifications.send');
});
