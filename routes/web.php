<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\SubcategoryController;

Route::get('/', [SubcategoryController::class, 'index'])->name('subcategories.index');
Route::resource('subcategories', SubcategoryController::class)->except(['index']);
