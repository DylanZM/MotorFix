<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CarsController;
use App\Http\Controllers\userController;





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



//cars


Route::get('/car', function(){
    return 'obteniendo todos los vehiculos';
});


Route::get('/car/{id}',function($id){
    return 'obteniendo un vehiculo: ' . $id;
});



Route::post('/car',function(){
    return 'creando un vehiculo';
});



Route::put('/car/{id}',function($id){
    return 'actualizando un vehiculo: ' . $id;
});


Route::delete('/car/{id}',function($id){
    return 'eliminando un vehiculo: ' . $id;
});


//services




