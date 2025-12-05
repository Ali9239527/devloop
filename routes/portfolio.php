<?php
use App\Http\Controllers\Portfolio\PortfolioController;


Route::get('portfolio/{user_name}',[PortfolioController::class,'index'])->name('portfolio');
Route::post('contact/user',[PortfolioController::class,'contact'])->name('portfolio.contact');