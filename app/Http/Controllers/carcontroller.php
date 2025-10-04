<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cars;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

/**
 * CarController
 * 
 * Handles all vehicle-related operations including CRUD operations,
 * vehicle ownership management, and filtering by client/owner.
 * 
 * Note: Authentication is temporarily disabled for testing purposes.
 * In production, enable authentication checks for security.
 */
class carcontroller extends Controller
{
    /**
     * Create a new vehicle record
     * 
     * Creates a vehicle and associates it with a user (owner).
     * If no user_id is provided, it automatically assigns the first available user.
     * 
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse Created vehicle data with owner info
     */
    public function store(Request $request){
        // TEMPORARILY COMMENTED FOR TESTING - Enable in production
        // Authentication check
        // if (!Auth::check()) {
        //     return response()->json([
        //         'message' => 'Unauthorized. Please login first.',
        //         'status' => 401
        //     ], 401);
        // }

        // Extract data from request (handles both JSON and form data)
        $data = $request->json()->all() ?: $request->all();
        
        // Auto-assign owner if not specified (for testing purposes)
        if (!isset($data['user_id'])) {
            // For testing: use the first available user
            $firstUser = User::first();
            if ($firstUser) {
                $data['user_id'] = $firstUser->id;
            } else {
                return response()->json([
                    'message' => 'No users found. Create a user first.',
                    'status' => 400
                ], 400);
            }
        }

        // Validate input data
        $validator = Validator::make($data, [
            'user_id' => 'required|exists:users,id',        // Must be valid user ID
            'brand' => 'required|string|max:50',            // Vehicle brand (e.g., Toyota)
            'model' => 'required|string|max:50',            // Vehicle model (e.g., Corolla)
            'year' => 'required|integer|min:1900|max:' . (date('Y') + 1), // Valid year range
            'license_plate' => 'required|string|max:20|unique:cars', // Unique license plate
            'observations' => 'nullable|string'             // Optional notes about the vehicle
        ]);

        if ($validator->fails()) {
           return response()->json([
                'message' => 'Validation failed',
                'status' => 400,
                'errors' => $validator->errors()
           ], 400);
        }
        
        // Create vehicle record
        $car = Cars::create($data);

        return response()->json([
            'message' => 'Vehicle created successfully',
            'car' => $car->load('user') // Include owner information
        ], 201);
    }

    /**
     * Display a listing of all vehicles
     * 
     * Returns all vehicles with their owner information.
     * In production, this should be filtered based on user permissions.
     * 
     * @return \Illuminate\Http\JsonResponse List of all vehicles with owners
     */
    public function index(){
        // TEMPORARILY COMMENTED FOR TESTING - Enable in production
        // if (!Auth::check()) {
        //     return response()->json([
        //         'message' => 'Unauthorized. Please login first.',
        //         'status' => 401
        //     ], 401);
        // }

        // Get all vehicles with owner information
        $cars = Cars::with('user')->get();
        
        return response()->json([
            'cars' => $cars,
            'total' => $cars->count()
        ], 200);
    }

    /**
     * Display the specified vehicle
     * 
     * @param  int  $id Vehicle ID to retrieve
     * @return \Illuminate\Http\JsonResponse Vehicle data with owner info or 404
     */
    public function show($id){
        // TEMPORARILY COMMENTED FOR TESTING - Enable in production
        // if (!Auth::check()) {
        //     return response()->json([
        //         'message' => 'Unauthorized. Please login first.',
        //         'status' => 401
        //     ], 401);
        // }

        $car = Cars::with('user')->find($id);

        if (!$car) {
            return response()->json([
                'message' => 'Vehicle not found',
                'status' => 404
            ], 404);
        }

        return response()->json($car, 200);
    }

    /**
     * Update the specified vehicle
     * 
     * Updates vehicle information. In production, should check if user
     * owns the vehicle or is an admin before allowing updates.
     * 
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id Vehicle ID to update
     * @return \Illuminate\Http\JsonResponse Updated vehicle data or error
     */
    public function update(Request $request, $id){
        $car = Cars::find($id);

        if (!$car) {
            return response()->json([
                'message' => 'Vehicle not found',
                'status' => 404
            ], 404);
        }

        $data = $request->json()->all() ?: $request->all();

        // Validate input data (all fields optional with 'sometimes')
        $validator = Validator::make($data, [
            'user_id' => 'sometimes|exists:users,id',
            'brand' => 'sometimes|string|max:50',
            'model' => 'sometimes|string|max:50',
            'year' => 'sometimes|integer|min:1900|max:' . (date('Y') + 1),
            'license_plate' => 'sometimes|string|max:20|unique:cars,license_plate,' . $id,
            'observations' => 'nullable|string'
        ]);

        if ($validator->fails()) {
           return response()->json([
                'message' => 'Validation failed',
                'status' => 400,
                'errors' => $validator->errors()
           ], 400);
        }

        // Update vehicle with provided data
        $car->update($data);

        return response()->json([
            'message' => 'Vehicle updated successfully',
            'car' => $car->load('user')
        ], 200);
    }

    /**
     * Remove the specified vehicle from storage
     * 
     * @param  int  $id Vehicle ID to delete
     * @return \Illuminate\Http\JsonResponse Success message or error
     */
    public function destroy($id){
        $car = Cars::find($id);

        if (!$car) {
            return response()->json([
                'message' => 'Vehicle not found',
                'status' => 404
            ], 404);
        }

        $car->delete();

        return response()->json([
            'message' => 'Vehicle deleted successfully'
        ], 200);
    }

    /**
     * Get all vehicles belonging to a specific client
     * 
     * Useful for admin dashboards to see all vehicles owned by a particular client.
     * 
     * @param  int  $clientId User ID of the client
     * @return \Illuminate\Http\JsonResponse Client info and their vehicles
     */
    public function getCarsByClient($clientId){
        $client = User::find($clientId);
        if (!$client) {
            return response()->json([
                'message' => 'Client not found',
                'status' => 404
            ], 404);
        }

        // Get all vehicles owned by this client
        $cars = Cars::with('user')->where('user_id', $clientId)->get();

        return response()->json([
            'client' => [
                'id' => $client->id,
                'name' => $client->name,
                'email' => $client->email,
                'role' => $client->role
            ],
            'cars' => $cars,
            'total' => $cars->count()
        ], 200);
    }

    /**
     * Get vehicles for the authenticated user
     * 
     * Currently returns all vehicles for testing purposes.
     * In production, this should return only the authenticated user's vehicles.
     * 
     * @return \Illuminate\Http\JsonResponse User's vehicles (or all for testing)
     */
    public function getMyCars(){
        // For testing: return all vehicles
        // In production, this should filter by authenticated user:
        // $cars = Cars::with('user')->where('user_id', Auth::id())->get();
        $cars = Cars::with('user')->get();

        return response()->json([
            'message' => 'All vehicles (testing mode - normally would show only user vehicles)',
            'cars' => $cars,
            'total' => $cars->count()
        ], 200);
    }
}