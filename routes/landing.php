<?php
use App\Http\Controllers\FrontEnd\Landing\HomeController;




Route::get('/',[HomeController::class, 'index'])->name('home');
