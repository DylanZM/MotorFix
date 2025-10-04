<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\Cars;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class ServiceController extends Controller
{
    /**
     * Obtener todos los servicios
     */
    public function index(){
        $services = Service::with(['car', 'user'])->orderBy('request_date', 'desc')->get();
        
        return response()->json([
            'services' => $services,
            'total' => $services->count(),
            'pending' => $services->where('status', 'Pendiente')->count(),
            'in_progress' => $services->where('status', 'En proceso')->count(),
            'resolved' => $services->where('status', 'Resuelto')->count(),
        ], 200);
    }

    /**
     * Crear un nuevo servicio
     */
    public function store(Request $request){
        $data = $request->json()->all() ?: $request->all();
        
        // Si no especifica fecha, usar la actual
        if (!isset($data['request_date'])) {
            $data['request_date'] = now();
        }

        // Si no especifica estado, usar 'Pendiente'
        if (!isset($data['status'])) {
            $data['status'] = 'Pendiente';
        }

        $validator = Validator::make($data, [
            'car_id' => 'required|exists:cars,id',
            'user_id' => 'required|exists:users,id',
            'request_date' => 'sometimes|date',
            'status' => 'sometimes|in:Pendiente,En proceso,Resuelto',
        ]);

        if ($validator->fails()) {
           return response()->json([
                'message' => 'Validation failed',
                'status' => 400,
                'errors' => $validator->errors()
           ], 400);
        }

        // Verificar que el vehículo pertenezca al cliente
        $car = Cars::find($data['car_id']);
        if ($car->user_id != $data['user_id']) {
            return response()->json([
                'message' => 'The vehicle does not belong to the specified client.',
                'status' => 400
            ], 400);
        }
        
        $service = Service::create($data);

        return response()->json([
            'message' => 'Service created successfully',
            'service' => $service->load(['car', 'user'])
        ], 201);
    }

    /**
     * Mostrar un servicio específico
     */
    public function show($id){
        $service = Service::with(['car', 'user'])->find($id);

        if (!$service) {
            return response()->json([
                'message' => 'Service not found',
                'status' => 404
            ], 404);
        }

        return response()->json($service, 200);
    }

    /**
     * Actualizar un servicio
     */
    public function update(Request $request, $id){
        $service = Service::find($id);

        if (!$service) {
            return response()->json([
                'message' => 'Service not found',
                'status' => 404
            ], 404);
        }

        $data = $request->json()->all() ?: $request->all();

        $validator = Validator::make($data, [
            'car_id' => 'sometimes|exists:cars,id',
            'user_id' => 'sometimes|exists:users,id',
            'request_date' => 'sometimes|date',
            'status' => 'sometimes|in:Pendiente,En proceso,Resuelto',
        ]);

        if ($validator->fails()) {
           return response()->json([
                'message' => 'Validation failed',
                'status' => 400,
                'errors' => $validator->errors()
           ], 400);
        }

        // Si se cambia el vehículo, verificar que pertenezca al cliente
        if (isset($data['car_id']) && isset($data['user_id'])) {
            $car = Cars::find($data['car_id']);
            if ($car->user_id != $data['user_id']) {
                return response()->json([
                    'message' => 'The vehicle does not belong to the specified client.',
                    'status' => 400
                ], 400);
            }
        }

        $service->update($data);

        return response()->json([
            'message' => 'Service updated successfully',
            'service' => $service->load(['car', 'user'])
        ], 200);
    }

    /**
     * Eliminar un servicio
     */
    public function destroy($id){
        $service = Service::find($id);

        if (!$service) {
            return response()->json([
                'message' => 'Service not found',
                'status' => 404
            ], 404);
        }

        $service->delete();

        return response()->json([
            'message' => 'Service deleted successfully'
        ], 200);
    }

    /**
     * Obtener servicios por estado
     */
    public function getByStatus($status){
        $validStatuses = ['Pendiente', 'En proceso', 'Resuelto'];
        
        if (!in_array($status, $validStatuses)) {
            return response()->json([
                'message' => 'Invalid status. Valid statuses are: ' . implode(', ', $validStatuses),
                'status' => 400
            ], 400);
        }

        $services = Service::with(['car', 'user'])
                          ->where('status', $status)
                          ->orderBy('request_date', 'desc')
                          ->get();

        return response()->json([
            'status' => $status,
            'services' => $services,
            'total' => $services->count()
        ], 200);
    }

    /**
     * Obtener servicios de un cliente específico
     */
    public function getByClient($clientId){
        $client = User::find($clientId);
        if (!$client) {
            return response()->json([
                'message' => 'Client not found',
                'status' => 404
            ], 404);
        }

        $services = Service::with(['car', 'user'])
                          ->where('user_id', $clientId)
                          ->orderBy('request_date', 'desc')
                          ->get();

        return response()->json([
            'client' => $client,
            'services' => $services,
            'total' => $services->count()
        ], 200);
    }

    /**
     * Obtener servicios de un vehículo específico
     */
    public function getByCar($carId){
        $car = Cars::with('user')->find($carId);
        if (!$car) {
            return response()->json([
                'message' => 'Car not found',
                'status' => 404
            ], 404);
        }

        $services = Service::with(['car', 'user'])
                          ->where('car_id', $carId)
                          ->orderBy('request_date', 'desc')
                          ->get();

        return response()->json([
            'car' => $car,
            'services' => $services,
            'total' => $services->count()
        ], 200);
    }

    /**
     * Cambiar estado de un servicio
     */
    public function updateStatus(Request $request, $id){
        $service = Service::find($id);

        if (!$service) {
            return response()->json([
                'message' => 'Service not found',
                'status' => 404
            ], 404);
        }

        $data = $request->json()->all() ?: $request->all();

        $validator = Validator::make($data, [
            'status' => 'required|in:Pendiente,En proceso,Resuelto',
        ]);

        if ($validator->fails()) {
           return response()->json([
                'message' => 'Validation failed',
                'status' => 400,
                'errors' => $validator->errors()
           ], 400);
        }

        $service->update(['status' => $data['status']]);

        return response()->json([
            'message' => 'Service status updated successfully',
            'service' => $service->load(['car', 'user'])
        ], 200);
    }
}