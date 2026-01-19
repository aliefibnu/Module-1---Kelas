<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KelasController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('kelas', KelasController::class)->parameters(['kelas' => 'kelas']);
