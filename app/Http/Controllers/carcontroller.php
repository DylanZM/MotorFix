<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cars;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class carcontroller extends Controller
{
    /**
     * Crear un nuevo vehículo - SIN AUTENTICACIÓN PARA TESTING
     */
    public function store(Request $request){
        // COMENTADO TEMPORALMENTE PARA TESTING
        // Verificar autenticación
        // if (!Auth::check()) {
        //     return response()->json([
        //         'message' => 'Unauthorized. Please login first.',
        //         'status' => 401
        //     ], 401);
        // }

        // Obtener datos del request
        $data = $request->json()->all() ?: $request->all();
        
        // Si no especifica user_id, usar un valor por defecto para testing
        if (!isset($data['user_id'])) {
            // Para testing, usar el primer usuario que encuentre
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

        $validator = Validator::make($data, [
            'user_id' => 'required|exists:users,id',
            'brand' => 'required|string|max:50',
            'model' => 'required|string|max:50',
            'year' => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'license_plate' => 'required|string|max:20|unique:cars',
            'observations' => 'nullable|string'
        ]);

        if ($validator->fails()) {
           return response()->json([
                'message' => 'Validation failed',
                'status' => 400,
                'errors' => $validator->errors()
           ], 400);
        }
        
        $car = Cars::create($data);

        return response()->json([
            'message' => 'Vehicle created successfully',
            'car' => $car->load('user')
        ], 201);
    }

    /**
     * Obtener todos los vehículos - SIN AUTENTICACIÓN PARA TESTING
     */
    public function index(){
        // COMENTADO TEMPORALMENTE PARA TESTING
        // if (!Auth::check()) {
        //     return response()->json([
        //         'message' => 'Unauthorized. Please login first.',
        //         'status' => 401
        //     ], 401);
        // }

        $cars = Cars::with('user')->get();
        
        return response()->json([
            'cars' => $cars,
            'total' => $cars->count()
        ], 200);
    }

    /**
     * Mostrar un vehículo específico - SIN AUTENTICACIÓN PARA TESTING
     */
    public function show($id){
        // COMENTADO TEMPORALMENTE PARA TESTING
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
     * Actualizar un vehículo - SIN AUTENTICACIÓN PARA TESTING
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

        $car->update($data);

        return response()->json([
            'message' => 'Vehicle updated successfully',
            'car' => $car->load('user')
        ], 200);
    }

    /**
     * Eliminar un vehículo - SIN AUTENTICACIÓN PARA TESTING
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









    public function getCarsByClient($clientId){
        $client = User::find($clientId);
        if (!$client) {
            return response()->json([
                'message' => 'Client not found',
                'status' => 404
            ], 404);
        }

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


      public function getMyCars(){
        // Para testing, devolver todos los vehículos
        // En producción, esto debería ser solo los del usuario autenticado
        $cars = Cars::with('user')->get();

        return response()->json([
            'message' => 'All vehicles (testing mode - normally would show only user vehicles)',
            'cars' => $cars,
            'total' => $cars->count()
        ], 200);
    }





















}