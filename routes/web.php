<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmailController;

Route::get('/', [EmailController::class, 'index'])->name('emails.index');
Route::post('/emails', [EmailController::class, 'store'])->name('emails.store');
