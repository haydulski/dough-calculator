<?php

use App\Http\Controllers\DoughController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', [DoughController::class, 'index'])->name('home');
Route::get('/dough', [DoughController::class, 'results'])->name('dough');
Route::get('/result', fn(Request $r) => redirect('/dough?' . http_build_query($r->query()), 301));
