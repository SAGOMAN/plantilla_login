<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Rutas de Autenticación (públicas)
Route::prefix('auth')->group(function () {
    Route::post('/login', [LoginController::class, 'login']);
    Route::get('/check', [LoginController::class, 'check']);
});

// Rutas de Autenticación (protegidas con Sanctum)
Route::middleware('auth:sanctum')->prefix('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout']);
    Route::get('/me', [LoginController::class, 'me']);
    Route::get('/programs', [LoginController::class, 'programs']);
});

// Rutas de Usuarios (protegidas con Sanctum)
Route::middleware('auth:sanctum')->prefix('users')->group(function () {
    Route::get('/', [UserController::class, 'index']);
    Route::post('/', [UserController::class, 'store']);
    Route::get('/{id}', [UserController::class, 'show']);
    Route::put('/{id}', [UserController::class, 'update']);
    Route::delete('/{id}', [UserController::class, 'destroy']);
    
    // Rutas de gestión de roles
    Route::post('/{id}/assign-role', [UserController::class, 'assignRole']);
    Route::post('/{id}/remove-role', [UserController::class, 'removeRole']);
    Route::post('/{id}/sync-roles', [UserController::class, 'syncRoles']);
});

// Rutas de Roles (protegidas con Sanctum)
Route::middleware('auth:sanctum')->prefix('roles')->group(function () {
    Route::get('/', [RoleController::class, 'index']);
    Route::get('/list', [RoleController::class, 'list']);
    Route::post('/', [RoleController::class, 'store']);
    Route::get('/{id}', [RoleController::class, 'show']);
    Route::put('/{id}', [RoleController::class, 'update']);
    Route::delete('/{id}', [RoleController::class, 'destroy']);
    Route::post('/{id}/activate', [RoleController::class, 'activate']);
    Route::post('/{id}/deactivate', [RoleController::class, 'deactivate']);
    Route::get('/{id}/users', [RoleController::class, 'users']);
});

// Rutas de Programas (protegidas con Sanctum)
Route::middleware('auth:sanctum')->prefix('programs')->group(function () {
    Route::get('/', [ProgramController::class, 'index']);
    Route::get('/list', [ProgramController::class, 'list']);
    Route::post('/', [ProgramController::class, 'store']);
    Route::get('/{id}', [ProgramController::class, 'show']);
    Route::put('/{id}', [ProgramController::class, 'update']);
    Route::delete('/{id}', [ProgramController::class, 'destroy']);
    Route::post('/{id}/activate', [ProgramController::class, 'activate']);
    Route::post('/{id}/deactivate', [ProgramController::class, 'deactivate']);
    
    // Rutas de gestión de roles
    Route::post('/{id}/assign-role', [ProgramController::class, 'assignRole']);
    Route::post('/{id}/remove-role', [ProgramController::class, 'removeRole']);
    Route::post('/{id}/sync-roles', [ProgramController::class, 'syncRoles']);
    Route::get('/{id}/roles', [ProgramController::class, 'roles']);
    Route::get('/by-role/{roleId}', [ProgramController::class, 'byRole']);
});
