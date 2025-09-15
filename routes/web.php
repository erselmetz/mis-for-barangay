<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('officers', 'officers')
    ->middleware(['auth', 'verified'])
    ->name('officers');

Route::view('residents', 'residents')
    ->middleware(['auth', 'verified'])
    ->name('residents');

Route::view('certificates', 'certificates')
    ->middleware(['auth','verified'])
    ->name('certificates');

Route::view('profile', 'profile')
    ->middleware(['auth','verified'])
    ->name('profile');

Route::middleware('auth')->group(function(){
    Route::view('manage-team','livewire.team.manage')->name('manageteam');
});

require __DIR__.'/auth.php';
