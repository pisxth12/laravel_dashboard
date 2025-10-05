<?php

use App\Http\Controllers\ProductController;
use App\Models\Product;
use Illuminate\Support\Facades\Route;

Route::get('/',[ProductController::class,'showProduct']);
Route::get('/product',[ProductController::class,'product'])->name('product.list');
Route::get('/product/create',[ProductController::class,'create'])->name('product.create');
Route::get('/product/edit/{id}',[ProductController::class,'edit'])->name('product.edit');
Route::post('/product/store',[ProductController::class,'store'])->name('product.store');
Route::get('product/{id}',[ProductController::class ,'delete'])->name('product.delete');
Route::post('/product/selectDelete',[ProductController::class,'selectDelete'])->name('product.selectDelete');
Route::post('/product/update/{id}',[ProductController::class,'update'])->name('product.update');