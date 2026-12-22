<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
});


Route::get('/cabra', function () {
    return view('cabra'); 
});

Route::get('/obeja', function () {
    return view('obeja'); 
});





Route::get('/index', function () {
    return view('index');   // o el nombre de tu vista
})->name('index');