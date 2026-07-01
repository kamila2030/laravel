<?php

use App\Http\Controllers\ServiceController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\SpecialistController;
use App\Http\Controllers\AboutController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ServiceController::class, 'home'])->name('home');
Route::get('/services', [ServiceController::class, 'index'])->name('services');
Route::get('/specialists-list', [SpecialistController::class, 'index'])->name('specialists.list');
Route::get('/about', [AboutController::class, 'index'])->name('about');
Route::get('/appointment/{serviceId?}', [AppointmentController::class, 'showSpecialists'])->name('appointment.form');
Route::get('/get-specialists/{serviceId}', [AppointmentController::class, 'getSpecialistsByService'])->name('get.specialists');
Route::post('/appointment', [AppointmentController::class, 'store'])->name('appointment.store');