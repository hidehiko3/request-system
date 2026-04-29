<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Staff\Dashboard as StaffDashboard;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/staff', StaffDashboard::class)->name('staff.dashboard');
