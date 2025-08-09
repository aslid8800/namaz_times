<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NamazTimeController;

 

 

Route::get('/', [NamazTimeController::class, 'show'])->name('namaz.show');

Route::get('/admin/namaz', [NamazTimeController::class, 'index'])->name('admin.namaz');
Route::post('/admin/namaz/update', [NamazTimeController::class, 'update'])->name('admin.namaz.update');
