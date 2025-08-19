<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages.Home');
})->name('Home');

Route::get('/Home', function () {
    return view('pages.Home');
});
Route::get('/Load', function () {
    return view('pages.Load');
})->name('Load');

Route::get('/Record', function () {
    return view('pages.Record');
})->name('Record');
