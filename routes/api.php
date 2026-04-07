<?php

use App\Http\Controllers\admin\AdminController;
use App\Http\Controllers\AspirasiController;
use App\Http\Controllers\auth\authUserController;
use App\Http\Controllers\auth\createUserController;
use App\Http\Controllers\CategoryController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// aspirasi
Route::get('/index', [AspirasiController::class, 'index'])->middleware('auth:sanctum');
Route::get('/feedback', [AdminController::class, 'indexF']);
Route::get('/category', [AdminController::class, 'indexC']);

Route::prefix('aspirasi')->middleware(['role:student', 'auth:sanctum'])->group(function(){
    Route::post('/store', [AspirasiController::class, 'create'])->middleware('auth:sanctum');
    Route::post('/update/{id}', [AspirasiController::class, 'update'])->middleware('auth:sanctum');
    Route::post('/delete/{id}', [AspirasiController::class, 'delete'])->middleware('auth:sanctum');
    Route::post('/destroy/{id}', [AspirasiController::class, 'forcedelete'])->middleware('auth:sanctum');
    Route::post('/force/{id}', [AspirasiController::class, 'destroy'])->middleware('auth:sanctum');
});

// category
Route::prefix('category')->group(function(){
    Route::get('/index',[CategoryController::class, 'index']);
    Route::post('/store',[CategoryController::class, 'store']);
    Route::delete('/destroy/{id}',[CategoryController::class, 'destroy']);
    Route::post('/update/{id}',[CategoryController::class, 'update']);
});

// auth
Route::prefix('admin')->middleware(['role:admin', 'auth:sanctum'])->group(function(){
    Route::post('/createStudents', [createUserController::class, 'createSiswa']);
    Route::post('/updateStudents/{id}', [createUserController::class, 'updateSiswa']);
    Route::post('/delete/{id}', [createUserController::class, 'delete']);
    Route::post('/createAdmin', [createUserController::class, 'createAdmin']);
    Route::post('/updateAdmin/{id}', [createUserController::class, 'updateAdmin']);
    Route::post('/aspirasi/{id}/feedback',[AdminController::class, 'feedback']);
    Route::post('/aspirasi/{id}/updateS',[AdminController::class, 'updates']);
});

Route::prefix('auth')->group(function(){
     Route::post('/Login', [authUserController::class, 'login']);
     Route::get('/users', [authUserController::class, 'index']);
     Route::post('/logout', [authUserController::class, 'logout'])->middleware('auth:sanctum');
});

