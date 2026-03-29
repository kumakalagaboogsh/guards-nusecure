<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->name('dashboard');

Route::get('/login', function () {
    return view('login');
})->name('login');

Route::get('/register', function () {
    return view('register');
})->name('register');

Route::get('/register1', function () {
    return view('register1');
})->name('register1');

Route::get('/register2', function () {
    return view('register2');
})->name('register2');

Route::get('/register3', function () {
    return view('register3');
})->name('register3');

Route::get('/register4', function () {
    return view('register4');
})->name('register4');

Route::get('/active', function () {
    return view('active');
})->name('active');

Route::get('/exit', function () {
    return view('exit');
})->name('exit');

Route::get('/exit2', function () {
    return view('exit2');
})->name('exit2');