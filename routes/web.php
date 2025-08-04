<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\StudentRecordController;


Route::get('/', [StudentRecordController::class, 'index']);
