<?php

use App\Http\Controllers\StudentController;

Route::get('/siswa', [StudentController::class, 'index']);
Route::post('/siswa/daftar', [StudentController::class, 'store']);