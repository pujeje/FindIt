<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('homepage');
});

Route::get('/catalog', function () {
    return view('catalog');
});

Route::get('/item-detail', function () {
    return view('item-detail');
});

Route::get('/report', function () {
    return view('report');
});

Route::get('/how-it-works', function () {
    return view('how-it-works');
});