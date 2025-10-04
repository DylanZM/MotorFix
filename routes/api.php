<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CarsController;
use App\Http\Controllers\userController;
use App\Http\Controllers\carcontroller;

// CRUD completo de usuarios
Route::get('/user', [userController::class, 'index']);
Route::get('/user/{id}', [userController::class, 'show']);
Route::post('/user', [userController::class, 'store']);
Route::put('/user/{id}', [userController::class, 'update']);
Route::delete('/user/{id}', [userController::class, 'destroy']);

// Rutas especiales para administración
Route::post('/admin/create-first', [userController::class, 'createFirstAdmin']);
Route::get('/admin/check-exists', [userController::class, 'checkAdminExists']);
Route::get('/admin/users/{role}', [userController::class, 'getUsersByRole']);

// CRUD completo de vehículos - CONECTAR CON EL CONTROLADOR
Route::get('/car', [carcontroller::class, 'index']);
Route::get('/car/{id}', [carcontroller::class, 'show']);
Route::post('/car', [carcontroller::class, 'store']);
Route::put('/car/{id}', [carcontroller::class, 'update']);
Route::delete('/car/{id}', [carcontroller::class, 'destroy']);

// Rutas especiales para vehículos
Route::get('/cars/client/{clientId}', [carcontroller::class, 'getCarsByClient']); // Solo admin
Route::get('/my-cars', [carcontroller::class, 'getMyCars']); // Usuario autenticado

// Información de la API
Route::get('/info', function () {
    return response()->json([
        'api' => 'MotorFix API',
        'version' => '1.0',
        'description' => 'Sistema de gestión de talleres mecánicos',
        'endpoints' => [
            'users' => '/api/user',
            'cars' => '/api/car',
            'admin' => '/api/admin/*'
        ]
    ]);
});

//services (para futuro)
// Route::get('/service', [ServiceController::class, 'index']);
// Route::post('/service', [ServiceController::class, 'store']);