<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CarsController;
use App\Http\Controllers\userController;
use App\Http\Controllers\carcontroller;
use App\Http\Controllers\serviceController;
use App\Http\Controllers\problemsController;
use App\Http\Controllers\diagnosticsController;


/**
 * MotorFix API Routes
 * 
 * This file defines all API endpoints for the MotorFix automotive repair management system.
 * The system manages Users (clients, mechanics, admins), Cars (vehicles), Services (repair requests),
 * and Problems (detailed issue reports within services).
 * 
 * Route Structure:
 * - /api/user/* - User management and authentication
 * - /api/car/* - Vehicle management
 * - /api/service/* - Service request management
 * - /api/problem/* - Problem report management
 * - /api/admin/* - Administrative functions
 */

// ==========================================
// USER MANAGEMENT ROUTES
// ==========================================

/**
 * Standard CRUD operations for users
 * Handles clients, mechanics, and admin users
 */
Route::get('/user', [userController::class, 'index']);           // Get all users
Route::get('/user/{id}', [userController::class, 'show']);       // Get specific user
Route::post('/user', [userController::class, 'store']);          // Create new user (with role-based permissions)
Route::put('/user/{id}', [userController::class, 'update']);     // Update user (with permission checks)
Route::delete('/user/{id}', [userController::class, 'destroy']); // Delete user (admin only)

/**
 * Special administrative routes for user management
 */
Route::post('/admin/create-first', [userController::class, 'createFirstAdmin']);  // Create initial admin user
Route::get('/admin/check-exists', [userController::class, 'checkAdminExists']);   // Check if admin exists
Route::get('/admin/users/{role}', [userController::class, 'getUsersByRole']);     // Filter users by role

// ==========================================
// VEHICLE MANAGEMENT ROUTES
// ==========================================

/**
 * Standard CRUD operations for vehicles
 * Links vehicles to their owners (users)
 */
Route::get('/car', [carcontroller::class, 'index']);           // Get all vehicles
Route::get('/car/{id}', [carcontroller::class, 'show']);       // Get specific vehicle
Route::post('/car', [carcontroller::class, 'store']);          // Create new vehicle
Route::put('/car/{id}', [carcontroller::class, 'update']);     // Update vehicle
Route::delete('/car/{id}', [carcontroller::class, 'destroy']); // Delete vehicle

/**
 * Special routes for vehicle filtering and ownership
 */
Route::get('/cars/client/{clientId}', [carcontroller::class, 'getCarsByClient']); // Get all vehicles owned by client
Route::get('/my-cars', [carcontroller::class, 'getMyCars']);                      // Get current user's vehicles

// ==========================================
// SERVICE REQUEST MANAGEMENT ROUTES
// ==========================================

/**
 * Standard CRUD operations for service requests
 * Links clients, their vehicles, and service status tracking
 */
Route::get('/service', [serviceController::class, 'index']);           // Get all services with statistics
Route::get('/service/{id}', [serviceController::class, 'show']);       // Get specific service
Route::post('/service', [serviceController::class, 'store']);          // Create new service request
Route::put('/service/{id}', [serviceController::class, 'update']);     // Update service
Route::delete('/service/{id}', [serviceController::class, 'destroy']); // Delete service

/**
 * Special routes for service filtering and status management
 */
Route::get('/services/status/{status}', [serviceController::class, 'getByStatus']);     // Filter by status (Pendiente/En proceso/Resuelto)
Route::get('/services/client/{clientId}', [serviceController::class, 'getByClient']);   // Get all services for a client
Route::get('/services/car/{carId}', [serviceController::class, 'getByCar']);           // Get service history for a vehicle
Route::patch('/service/{id}/status', [serviceController::class, 'updateStatus']);      // Update only service status

// ==========================================
// PROBLEM REPORT MANAGEMENT ROUTES
// ==========================================

/**
 * Standard CRUD operations for problem reports
 * Detailed issue descriptions within service requests
 */
Route::get('/problem', [problemsController::class, 'index']);           // Get all problems
Route::get('/problem/{id}', [problemsController::class, 'show']);       // Get specific problem
Route::post('/problem', [problemsController::class, 'store']);          // Create new problem report
Route::put('/problem/{id}', [problemsController::class, 'update']);     // Update problem
Route::delete('/problem/{id}', [problemsController::class, 'destroy']); // Delete problem

/**
 * Special routes for problem filtering and analysis
 */
Route::get('/problems/service/{serviceId}', [problemsController::class, 'getByService']); // Problems within a service
Route::get('/problems/client/{clientId}', [problemsController::class, 'getByClient']);    // All client's problems
Route::get('/problems/car/{carId}', [problemsController::class, 'getByCar']);            // All problems for a vehicle


// Diagnostic ROUTES

Route::get('/diagnostic', [diagnosticsController::class, 'index']);
Route::get('/diagnostic/{id}', [diagnosticsController::class, 'show']);
Route::post('/diagnostic', [diagnosticsController::class, 'store']);
Route::put('/diagnostic/{id}', [diagnosticsController::class, 'update']);
Route::delete('/diagnostic/{id}', [diagnosticsController::class, 'destroy']);


// special routes diagnostic
Route::get('/diagnostics/status/{status}', [diagnosticsController::class, 'getByStatus']);
Route::get('/diagnostics/mechanic/{mechanicId}', [diagnosticsController::class, 'getByMechanic']);
Route::get('/diagnostics/service/{serviceId}', [diagnosticsController::class, 'getByService']);
Route::get('/diagnostics/client/{clientId}', [diagnosticsController::class, 'getByClient']);
Route::patch('/diagnostic/{id}/status', [diagnosticsController::class, 'updateStatus']);























// ==========================================
// API INFORMATION ROUTE
// ==========================================

/**
 * API information and available endpoints
 * Useful for API documentation and frontend applications
 */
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
            'diagnostics' => '/api/diagnostic',
            'admin' => '/api/admin/*'
        ],
        'status_values' => [
            'service_statuses' => ['Pendiente', 'En proceso', 'Resuelto'],
            'diagnostic_statuses' => ['En proceso', 'Resuelto'],
            'user_roles' => ['admin', 'user', 'mechanic']
        ]
    ]);
});

/**
 * Route Notes:
 * 
 * 1. Authentication is currently disabled for testing purposes
 * 2. In production, enable authentication middleware on protected routes
 * 3. Role-based permissions are implemented in controller logic
 * 4. All routes return JSON responses
 * 5. Foreign key relationships are validated in controllers
 * 6. Soft deletes could be implemented for data retention
 */