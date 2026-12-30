<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DatasetController;

Route::get('/', function () {
    return redirect('/dataset');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::get('/dataset', [DatasetController::class, 'index'])
        ->name('dataset.index');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    Route::middleware('role:admin')->group(function () {
        Route::get('/dataset/create', [DatasetController::class, 'create'])
            ->name('dataset.create');

        Route::post('/dataset', [DatasetController::class, 'store'])
            ->name('dataset.store');

        Route::get('/dataset/{dataset}/edit', [DatasetController::class, 'edit'])
            ->name('dataset.edit');

        Route::put('/dataset/{dataset}', [DatasetController::class, 'update'])
            ->name('dataset.update');

        Route::delete('/dataset/{dataset}', [DatasetController::class, 'destroy'])
            ->name('dataset.destroy');
    });
});