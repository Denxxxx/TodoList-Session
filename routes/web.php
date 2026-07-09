<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TestController;
use App\Http\Controllers\TodoController;
use App\Models\Test;

Route::get('/', [TestController::class, 'showData'])->name('test.showData');
Route::post('/add', [TestController::class, 'addData'])->name('test.addData');
Route::get('/edit/{id}', [TestController::class, 'editData'])->name('test.editData');
Route::put('/edit/{id}', [TestController::class, 'updateData'])->name('test.updateData');
Route::delete('/delete/{id}', [TestController::class, 'deleteData'])->name('test.deleteData');

Route::get('/todo', [TodoController::class, 'display'])->name('display');
Route::post('/todo/add', [TodoController::class, 'add'])->name('add');