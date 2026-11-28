<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\TaskController;
// Route::get('/', function () {
//     return view('welcome');
// });

// Route::get('/', function () {
//     return Inertia::render('Home');
// });
// Route::get('/about', function () {
//     return Inertia::render('About');
// });

// Route::get('/contact', function () {
//     return Inertia::render('Contact');

// });

Route::get('/', [TaskController::class, 'index'])->name('getdata');