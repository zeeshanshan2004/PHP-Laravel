<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Models\User;
use App\Http\Controllers\CategoryController;

use App\Models\Category;
use App\Http\Controllers\FormController;
//Form
Route::get('/form', [FormController::class, 'index']);
Route::post('/submit-data', [FormController::class, 'store']);

//categery
Route::get('/category', [CategoryController::class, 'create']);
Route::post('/category/store', [CategoryController::class, 'store']);
Route::get('/subcategory', [CategoryController::class, 'subCreate']);
Route::post('/subcategory/store', [CategoryController::class, 'subStore']);

// Usercontroller
Route::post('/', [UserController::class, 'product']);
Route::get('/', [UserController::class, 'index'])->name('user.index');
Route::post('/store-user', [UserController::class, 'store'])->name('user.store');
Route::get('/user/{id}', [UserController::class, 'show'])->name('user.show');
Route::get('/user/edit/{id}', [UserController::class, 'edit'])->name('user.edit');
Route::post('/user/update/{id}', [UserController::class, 'update'])->name('user.update');
Route::delete('/user/delete/{id}', [UserController::class, 'delete'])->name('user.delete');
