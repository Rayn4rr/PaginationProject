<?php

use App\Http\Controllers\BrandController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\LogOutController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\RegisterController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();

// });
Route::post('/register',[RegisterController::class,'register'])->name('register');
Route::post('/login',[LoginController::class,'login'])->name('login');

Route::get('/un-logged-in',[LoginController::class,'unLoggedIn'])->name('un-logged-in');

//middleware
Route::middleware('auth:sanctum')->group(function () {
//Product
Route::get('/products', [ProductController::class,'index']);
Route::post('/products', [ProductController::class,'store']);
Route::put('/products/{id}', [ProductController::class,'update']);
Route::delete('/products/{id}', [ProductController::class,'destroy']);
//Brand
Route::get('/brand', [BrandController::class,'index']);
Route::post('/brand', [BrandController::class,'store']);
Route::put('/brand/{id}', [BrandController::class,'update']);
Route::delete('/brand/{id}', [BrandController::class,'destroy']);
//Category
Route::get('/category', [CategoryController::class,'index']);
Route::post('/category', [CategoryController::class,'store']);
Route::put('/category/{id}', [CategoryController::class,'update']);
Route::delete('/category/{id}', [CategoryController::class,'destroy']);
//Logout
Route::post('/logout',[LogOutController::class,'logout']);
});
