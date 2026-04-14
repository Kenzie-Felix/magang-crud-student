<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use Termwind\Components\Raw;

Route::get('/', function () {
    return view('welcome');
});
Route::resource('students', StudentController::class);


