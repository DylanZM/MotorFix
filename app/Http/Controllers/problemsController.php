<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Problems;
use App\Models\Service;
use Illuminate\Support\Facades\Validator;

/**
 * ProblemsController
 * 
 * Manages problem reports within service requests.
 * Problems are detailed descriptions of issues found during vehicle inspection or service.
 * Each problem is linked to a specific service request.
 */
class problemsController extends Controller
{
    /**
     * Display a listing of all problems
     * 
     * Returns all problem records with their associated service, car, and user information.
     * Useful for getting a comprehensive view of all reported issues across the system.
     * 
     * @return \Illuminate\Http\JsonResponse List of all problems with relationships
     */
    public function index() {
        $problems = Problems::with(['service', 'service.car', 'service.user'])->get();
        
        return response()->json([
            'problems' => $problems,
            'total' => $problems->count()
        ], 200);
    }

    /**
     * Display the specified problem
     * 
     * @param  int  $id Problem ID to retrieve
     * @return \Illuminate\Http\JsonResponse Problem data with service/car/user info or 404
     */
    public function show($id) {
        $problem = Problems::with(['service', 'service.car', 'service.user'])->find($id);
        
        if (!$problem) {
            return response()->json([
                'message' => 'Problem not found',
                'status' => 404
            ], 404);
        }
        
        return response()->json($problem, 200);
    }

    /**
     * Create a new problem report
     * 
     * Creates a detailed problem description linked to a service request.
     * Validates that the service exists and loads related information.
     * 
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse Created problem data or validation errors
     */
    public function store(Request $request) {
        $data = $request->json()->all() ?: $request->all();

        // Validate input data
        $validator = Validator::make($data, [
            'service_id' => 'required|exists:services,id',       // Must be linked to valid service
            'description' => 'required|string|min:10|max:1000', // Detailed problem description
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'status' => 400,
                'errors' => $validator->errors()
            ], 400);
        }

        // Verify that the service exists and get additional information
        // This ensures data integrity and provides context for the problem
        $service = Service::with(['car', 'user'])->find($data['service_id']);
        
        // Create the problem record
        $problem = Problems::create($data);
        
        return response()->json([
            'message' => 'Problem created successfully',
            'problem' => $problem->load(['service', 'service.car', 'service.user'])
        ], 201);
    }

    /**
     * Update the specified problem
     * 
     * Updates problem information. Typically used to modify the description
     * or reassign the problem to a different service.
     * 
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id Problem ID to update
     * @return \Illuminate\Http\JsonResponse Updated problem data or error
     */
    public function update(Request $request, $id) {
        $problem = Problems::find($id);
        
        if (!$problem) {
            return response()->json([
                'message' => 'Problem not found',
                'status' => 404
            ], 404);
        }

        $data = $request->json()->all() ?: $request->all();

        // Validate input data (all fields optional with 'sometimes')
        $validator = Validator::make($data, [
            'service_id' => 'sometimes|exists:services,id',
            'description' => 'sometimes|string|min:10|max:1000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'status' => 400,
                'errors' => $validator->errors()
            ], 400);
        }

        // Update the problem record
        $problem->update($data);
        
        return response()->json([
            'message' => 'Problem updated successfully',
            'problem' => $problem->load(['service', 'service.car', 'service.user'])
        ], 200);
    }

    /**
     * Remove the specified problem from storage
     * 
     * @param  int  $id Problem ID to delete
     * @return \Illuminate\Http\JsonResponse Success message or error
     */
    public function destroy($id) {
        $problem = Problems::find($id);
        
        if (!$problem) {
            return response()->json([
                'message' => 'Problem not found',
                'status' => 404
            ], 404);
        }
        
        $problem->delete();
        
        return response()->json([
            'message' => 'Problem deleted successfully'
        ], 200);
    }

    /**
     * Get all problems for a specific service
     * 
     * Returns all problems reported within a particular service request.
     * Useful for mechanics to see all issues found during a single service session.
     * 
     * @param  int  $serviceId Service ID to filter problems by
     * @return \Illuminate\Http\JsonResponse Service info and its problems
     */
    public function getByService($serviceId) {
        $service = Service::with(['car', 'user'])->find($serviceId);
        
        if (!$service) {
            return response()->json([
                'message' => 'Service not found',
                'status' => 404
            ], 404);
        }

        // Get all problems for this specific service
        $problems = Problems::with(['service', 'service.car', 'service.user'])
                           ->where('service_id', $serviceId)
                           ->get();

        return response()->json([
            'service' => $service,
            'problems' => $problems,
            'total' => $problems->count()
        ], 200);
    }

    /**
     * Get all problems for a specific client
     * 
     * Returns all problems across all services for a particular client.
     * Useful for client service history and recurring issue tracking.
     * 
     * @param  int  $clientId User ID of the client
     * @return \Illuminate\Http\JsonResponse Client's problems across all services
     */
    public function getByClient($clientId) {
        // Use Eloquent relationship queries to find problems for this client
        // This query traverses: Problems -> Service -> User (where user_id = $clientId)
        $problems = Problems::with(['service', 'service.car', 'service.user'])
                           ->whereHas('service', function($query) use ($clientId) {
                               $query->where('user_id', $clientId);
                           })
                           ->get();

        return response()->json([
            'client_id' => $clientId,
            'problems' => $problems,
            'total' => $problems->count()
        ], 200);
    }

    /**
     * Get all problems for a specific vehicle
     * 
     * Returns all problems across all services for a particular vehicle.
     * Useful for vehicle maintenance history and identifying recurring issues with specific cars.
     * 
     * @param  int  $carId Vehicle ID
     * @return \Illuminate\Http\JsonResponse Vehicle's problems across all services
     */
    public function getByCar($carId) {
        // Use Eloquent relationship queries to find problems for this vehicle
        // This query traverses: Problems -> Service -> Car (where car_id = $carId)
        $problems = Problems::with(['service', 'service.car', 'service.user'])
                           ->whereHas('service', function($query) use ($carId) {
                               $query->where('car_id', $carId);
                           })
                           ->get();

        return response()->json([
            'car_id' => $carId,
            'problems' => $problems,
            'total' => $problems->count()
        ], 200);
    }
}