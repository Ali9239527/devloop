<?php
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\User\ResumeController;
use App\Http\Controllers\User\ProjectController;
use App\Http\Controllers\User\ServiceController;
use App\Http\Controllers\User\ContactUsController;

Route::get('/login',[AuthController::class, 'loginPage'])->name('dashboard.loginPage');
Route::get('/register',[AuthController::class, 'registerPage'])->name('dashboard.registerPage');
Route::post('dashboard/login',[AuthController::class, 'login'])->name('dashboard.login');
Route::post('dashboard/register',[AuthController::class, 'register'])->name('dashboard.register');
Route::get('dashboard/logout',[AuthController::class,'logout'])->name('dashboard.logout');

Route::prefix('user')->as('user.')->middleware('auth')->group(function () {
    Route::get('dashboard',[DashboardController::class, 'index'])->name('dashboard');
    Route::post('profile/update',[AuthController::class,'updateProfile'])->name('profile.update');
    Route::resource('resume',ResumeController::class);
    Route::resource('project',ProjectController::class);
    Route::resource('service',ServiceController::class);
    Route::get('messages',[ContactUsController::class,'index'])->name('message.index');
    Route::delete('messages/{id}',[ContactUsController::class,'destroy'])->name('message.destroy');
    Route::post('messages/bulk-delete',[ContactUsController::class,'bulkDestroy'])->name('message.bulkDestroy');
    Route::get('project/images/{id}',[ProjectController::class,'images'])->name('project.images');
    Route::delete('project/image/{id}',[ProjectController::class,'imageDelete'])->name('project.image.delete');
    Route::post('project/image/{id}',[ProjectController::class,'imageAdd'])->name('project.image.add');
});
