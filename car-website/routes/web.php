<?php

use App\Http\Controllers\PageController;
use App\Http\Controllers\CarController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/inventory', [PageController::class, 'inventory'])->name('inventory');
Route::get('/services', [PageController::class, 'services'])->name('services');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::get('/gallery', [PageController::class, 'gallery'])->name('gallery');

// Admin routes for car management
Route::post('/contact', [PageController::class, 'contactSubmit'])->name('contact.submit');
