<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Problems;
use App\Models\Service;
use Illuminate\Support\Facades\Validator;

class problemsController extends Controller
{
    /**
     * Obtener todos los problemas
     */
    public function index() {
        $problems = Problems::with(['service', 'service.car', 'service.user'])->get();
        
        return response()->json([
            'problems' => $problems,
            'total' => $problems->count()
        ], 200);
    }

    /**
     * Mostrar un problema específico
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
     * Crear un nuevo problema
     */
    public function store(Request $request) {
        $data = $request->json()->all() ?: $request->all();

        $validator = Validator::make($data, [
            'service_id' => 'required|exists:services,id',
            'description' => 'required|string|min:10|max:1000',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'status' => 400,
                'errors' => $validator->errors()
            ], 400);
        }

        // Verificar que el servicio existe y obtener información adicional
        $service = Service::with(['car', 'user'])->find($data['service_id']);
        
        $problem = Problems::create($data);
        
        return response()->json([
            'message' => 'Problem created successfully',
            'problem' => $problem->load(['service', 'service.car', 'service.user'])
        ], 201);
    }

    /**
     * Actualizar un problema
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

        $problem->update($data);
        
        return response()->json([
            'message' => 'Problem updated successfully',
            'problem' => $problem->load(['service', 'service.car', 'service.user'])
        ], 200);
    }

    /**
     * Eliminar un problema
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
     * Obtener problemas por servicio específico
     */
    public function getByService($serviceId) {
        $service = Service::with(['car', 'user'])->find($serviceId);
        
        if (!$service) {
            return response()->json([
                'message' => 'Service not found',
                'status' => 404
            ], 404);
        }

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
     * Obtener problemas por cliente
     */
    public function getByClient($clientId) {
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
     * Obtener problemas por vehículo
     */
    public function getByCar($carId) {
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