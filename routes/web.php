<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;

Route::view('/', 'pages.home');
Route::view('/about', 'pages.about');
Route::view('/skills', 'pages.skills');
Route::view('/projects', 'pages.projects');

Route::get('/contact', [ContactController::class, 'index'])
    ->name('contact');

Route::post('/contact', [ContactController::class, 'store'])
    ->name('contact.store');
