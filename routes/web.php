<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
})->name('index');

Route::get('/about', function () {
    return view('about');
})->name('about');

Route::get('/vismis', function () {
    return view('vismis');
})->name('vismis');

Route::get('/tartib', function () {
    return view('tartib');
})->name('tartib');