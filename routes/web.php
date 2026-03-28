<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn() => view('home'));
Route::get('/gallery', fn() => view('gallery'));
Route::get('/vlog', fn() => view('vlog'));
Route::get('/about', fn() => view('about'));
Route::get('/journal', function () {
    return view('journal');
});
