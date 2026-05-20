<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/painel', function () {
    return view('painel');
})->middleware('business.hours');

Route::get('/acesso-bloqueado', function () {
    return view('bloqueado');
});