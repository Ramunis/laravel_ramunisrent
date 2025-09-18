<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContractsController;
use App\Http\Controllers\BidController;



Route::post('register', [\App\Http\Controllers\AuthController::class,'register']);
Route::post('login', [\App\Http\Controllers\AuthController::class,'login']);

Route::middleware('auth:sanctum')->group(function () {

       Route::get('user', [\App\Http\Controllers\AuthController::class,'user']);
        Route::get('userdata', [\App\Http\Controllers\AuthController::class,'userdata']);
       Route::post('logout', [\App\Http\Controllers\AuthController::class,'logout']);
     
});

Route::get('/contracts', ContractsController::class .'@index')->name('contracts.index');
Route::get('/filter', ContractsController::class .'@filter')->name('contracts.filter');

Route::get('/archive', ContractsController::class .'@showarchive')->name('contracts.showarchive');

// returns a page that shows a full post
Route::get('/contracts/{id}', ContractsController::class .'@show')->name('contracts.show');

 // adds a post to the database
Route::post('/contracts', ContractsController::class .'@store')->name('contracts.store')->middleware('auth:sanctum');;
       // updates a post
Route::put('/contracts/{id}', ContractsController::class .'@update')->name('contracts.update')->middleware('auth:sanctum');;
       // deletes a post
Route::delete('/contracts/{id}', ContractsController::class .'@destroy')->name('contracts.destroy')->middleware('auth:sanctum');;

Route::get('/userrents', ContractsController::class .'@rentdata')->name('contracts.rentdata')->middleware('auth:sanctum');;


Route::get('/rents', ContractsController::class .'@showrent')->name('contracts.showrent');

Route::get('/shorts', ContractsController::class .'@showshort')->name('contracts.showshort');

Route::get('/search', ContractsController::class .'@search')->name('contracts.search');

Route::get('/bids', BidController::class .'@mybids')->name('bid.mybids')->middleware('auth:sanctum');

Route::get('/mybid', BidController::class .'@myclients')->name('bid.myclients')->middleware('auth:sanctum');

Route::post('/bid', BidController::class .'@create')->name('bid.create')->middleware('auth:sanctum');

Route::put('/bid/{id}', BidController::class .'@cancel')->name('bid.cancel')->middleware('auth:sanctum');

Route::put('/bidagree/{id}', BidController::class .'@agree')->name('bid.agree')->middleware('auth:sanctum');












