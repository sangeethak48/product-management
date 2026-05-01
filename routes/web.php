<?php
 
use Illuminate\Support\Facades\Route;
use App\Http\Controller\UserController;
use App\Http\Controller\ProductController;
Route::get('/dashboard', function () {
    return view('dashboard');
});


Route::get('/',[UserController::class,'reg']);
Route::post('/register',[UserController::class,'save']);
Route::get('/login',[UserController::class,'loginpg']);
Route::post('/login',[UserController::class,'login']);;
Route::get('/dashboard', [ProductController::class, 'index'])->name('dashboard');
Route::post('/logout', [UserController::class, 'logout'])->name('logout');

Route::get('/product/{id}',[UserController::class,'show']);
Route::put('/updateproduct/{id}',[ProductController::class,'update']);
Route::delete('/deleteproduct/{id}',[ProductController::class,'delete']);
Route::get('/editproduct/{id}',[ProductController::class,'edit']);
Route::get('/saveproduct',[ProductController::class,'save']);  
Route::get('/index',[ProductController::class,'index']);  
