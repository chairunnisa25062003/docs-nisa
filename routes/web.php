<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DocumentController;

Route::get('/', [DocumentController::class, 'index']);

Route::post('/save/{id}', [DocumentController::class, 'save']);