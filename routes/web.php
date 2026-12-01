<?php

use Illuminate\Support\Facades\Route;

Route::redirect('/', '/auth/login');

Route::view('/dashboard', 'dashboard')
    ->middleware('auth:identity')
    ->name('dashboard');
