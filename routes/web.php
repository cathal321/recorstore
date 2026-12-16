<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RecordController;
use App\Http\Controllers\ListController;



Route::get('/', function () {
    return view('welcome');
});

Route::get('/home', [RecordController::class,'index']);

Route::get('/list',function(){
    return view('list');
});

Route::post('/list',[RecordController::class, 'listitem'])->name('listitem');