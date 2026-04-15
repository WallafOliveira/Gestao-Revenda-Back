<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Request as FacadesRequest;
use Illuminate\Support\Facades\Route;

Route::post('/login', [UserController::class, 'Login'])->name('login');
Route::post('/register', [UserController::class, 'Register'])->name('register');

Route::middleware('auth:sanctum')->group(function () {
    // Rotas protegidas por autenticação
    Route::get('/user', function (FacadesRequest $request) {
        return $request->user();
    });
});
    