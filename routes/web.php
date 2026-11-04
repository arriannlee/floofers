<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});



Route::get('/products/{id}', function ($id) {
    return view('product', ['id' => $id]);
});
