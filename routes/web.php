<?php

use App\Http\Controllers\ListController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

// halaman utama -> tampilkan semua todo list
Route::get('/', [ListController::class, 'index'])->name('index');

// simpan list baru
Route::post('/list/store', [ListController::class, 'store'])->name('list.store');

// task actions
Route::post('/task/store', [TaskController::class, 'store'])->name('task.store');
Route::post('/task/toggle/{task}', [TaskController::class, 'toggle'])->name('task.toggle');
Route::delete('/task/{task}', [TaskController::class, 'destroy'])->name('task.destroy');
Route::put('/task/{task}', [TaskController::class, 'update'])->name('task.update');

