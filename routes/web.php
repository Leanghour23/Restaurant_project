<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

use App\Http\Controllers\FoodController;

Route::get('/', [FoodController::class, 'index']);
Route::post('/foods/store', [FoodController::class, 'store']);
Route::post('/foods/update/{id}', [FoodController::class, 'update']);
Route::get('/foods/delete/{id}', [FoodController::class, 'destroy']);
