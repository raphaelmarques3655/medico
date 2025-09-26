<?php

use App\Http\Controllers\CadastroController;
use App\Http\Controllers\MedicoController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/Medico', [MedicoController::class, 'store']);
Route::put('/Medico', [MedicoController::class, 'update']);
Route::get('/Medico/{id}', [MedicoController::class, 'show']);
Route::delete('/Medico/{id}', [MedicoController::class, 'Delete']);
Route::get('/Medico', [MedicoController::class, 'index']);



