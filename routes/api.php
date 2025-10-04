<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CarsController;
use App\Http\Controllers\userController;
use App\Http\Controllers\carcontroller;
use App\Http\Controllers\serviceController;
use App\Http\Controllers\problemsController;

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

// CRUD completo de vehículos
Route::get('/car', [carcontroller::class, 'index']);
Route::get('/car/{id}', [carcontroller::class, 'show']);
Route::post('/car', [carcontroller::class, 'store']);
Route::put('/car/{id}', [carcontroller::class, 'update']);
Route::delete('/car/{id}', [carcontroller::class, 'destroy']);

// Rutas especiales para vehículos
Route::get('/cars/client/{clientId}', [carcontroller::class, 'getCarsByClient']);
Route::get('/my-cars', [carcontroller::class, 'getMyCars']);

// CRUD completo de servicios
Route::get('/service', [serviceController::class, 'index']);
Route::get('/service/{id}', [serviceController::class, 'show']);
Route::post('/service', [serviceController::class, 'store']);
Route::put('/service/{id}', [serviceController::class, 'update']);
Route::delete('/service/{id}', [serviceController::class, 'destroy']);

// Rutas especiales para servicios
Route::get('/services/status/{status}', [serviceController::class, 'getByStatus']);
Route::get('/services/client/{clientId}', [serviceController::class, 'getByClient']);
Route::get('/services/car/{carId}', [serviceController::class, 'getByCar']);
Route::patch('/service/{id}/status', [serviceController::class, 'updateStatus']);

// CRUD completo de problemas
Route::get('/problem', [problemsController::class, 'index']);
Route::get('/problem/{id}', [problemsController::class, 'show']);
Route::post('/problem', [problemsController::class, 'store']);
Route::put('/problem/{id}', [problemsController::class, 'update']);
Route::delete('/problem/{id}', [problemsController::class, 'destroy']);

// Rutas especiales para problemas
Route::get('/problems/service/{serviceId}', [problemsController::class, 'getByService']);
Route::get('/problems/client/{clientId}', [problemsController::class, 'getByClient']);
Route::get('/problems/car/{carId}', [problemsController::class, 'getByCar']);

// Información de la API
Route::get('/info', function () {
    return response()->json([
        'api' => 'MotorFix API',
        'version' => '1.0',
        'description' => 'Sistema de gestión de talleres mecánicos',
        'endpoints' => [
            'users' => '/api/user',
            'cars' => '/api/car',
            'services' => '/api/service',
            'problems' => '/api/problem',
            'admin' => '/api/admin/*'
        ]
    ]);
});