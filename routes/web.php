<?php

use Illuminate\Support\Facades\Route;
use App\Http\controllers\Barang2Controller;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/barang',[Barang2Controller::class, 'index']);
