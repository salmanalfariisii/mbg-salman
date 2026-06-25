<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'home');
Route::view('/menu', 'menu');
Route::view('/tentang', 'tentang');
Route::view('/kontak', 'kontak');

