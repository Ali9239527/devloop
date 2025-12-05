<?php
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\PlanController;
use App\Http\Controllers\Admin\ContactUsController;
use App\Http\Controllers\Admin\MailController;

Route::get('admin',[AuthController::class, 'loginPage'])->name('dashboard.loginPage');
Route::post('dashboard/login',[AuthController::class, 'login'])->name('dashboard.login');
Route::get('dashboard/logout',[AuthController::class,'logout'])->name('dashboard.logout');

Route::prefix('admin')->as('admin.')->middleware('admin')->group(function () {
    Route::get('dashboard',[DashboardController::class, 'index'])->name('dashboard');
    Route::resource('user',UserController::class);
    Route::resource('plan',PlanController::class);
     Route::get('messages',[ContactUsController::class,'index'])->name('message.index');
      Route::get('announcements',[MailController::class,'index'])->name('announcement.index');
    Route::post('announcements/send',[MailController::class,'mail'])->name('announcement.send');
});