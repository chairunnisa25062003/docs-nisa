<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DocumentController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth'])->name('dashboard');

Route::middleware(['auth'])->group(function () {

    Route::get('/documents', [DocumentController::class, 'documents']);

    Route::post('/documents/create', [DocumentController::class, 'create']);

    Route::get('/editor/{id}', [DocumentController::class, 'index']);

    Route::post('/save/{id}', [DocumentController::class, 'save']);

});

require __DIR__.'/auth.php';