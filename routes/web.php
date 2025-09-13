<?php

use App\Http\Controllers\Api\CategoryController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});






// category api routes
Route::controller(CategoryController::class)->group(function (){
    Route::get('/api/category', 'index');
    Route::get('/api/category/{category}/details', 'show');
});




Route::get('/{any}', function () {
    return view('welcome');
})->where('any', '.*');