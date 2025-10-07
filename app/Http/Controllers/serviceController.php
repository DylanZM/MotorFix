<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Service;
use App\Models\Cars;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;


/**
 * ServiceController
 * 
 * Manages service requests in the automotive repair system.
 * Handles the relationship between clients, their vehicles, and service requests.
 * Tracks service status from 'Pendiente' (Pending) through 'En proceso' (In Progress) to 'Resuelto' (Resolved).
 */
class ServiceController extends Controller
{
    /**
     * Display a listing of all services with statistics
     * 
     * Returns all service records with associated car and user information,
     * plus counts for each status category.
     * 
     * @return \Illuminate\Http\JsonResponse Services list with status statistics
     */
    public function index(){
        $services = Service::with(['car', 'user', 'problem'])->orderBy('request_date', 'desc')->get();
        
        return response()->json([
            'services' => $services,
            'total' => $services->count(),
            'pending' => $services->where('status', 'Pendiente')->count(),
            'in_progress' => $services->where('status', 'En proceso')->count(),
            'resolved' => $services->where('status', 'Resuelto')->count(),
        ], 200);
    }


    public function create()
{
    // Obtén los vehículos del usuario autenticado
    $cars = \App\Models\Cars::where('user_id', Auth::id())->get();

    // Retorna la vista con los vehículos
    return view('user.services.request', compact('cars'));
}





    /**
     * Create a new service request
     * 
     * Creates a service request linking a client and their vehicle.
     * Validates that the specified vehicle belongs to the specified client.
     * 
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse Created service data or validation errors
     */
    public function store(Request $request){
    $data = $request->json()->all() ?: $request->all();
    $data['user_id'] = Auth::id();

    if (!isset($data['request_date'])) {
        $data['request_date'] = now();
    }
    if (!isset($data['status'])) {
        $data['status'] = 'Pendiente';
    }

    $validator = Validator::make($data, [
        'car_id' => 'required|exists:cars,id',
        'user_id' => 'required|exists:users,id',
        'request_date' => 'sometimes|date',
        'status' => 'sometimes|in:Pendiente,En proceso,Resuelto',
        'problems' => 'required|string|min:5', // Validar el campo de problema
    ]);

    if ($validator->fails()) {
        // Si es una solicitud web, redirigir con errores
        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'Validation failed',
                'status' => 400,
                'errors' => $validator->errors()
            ], 400);
        } else {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Por favor corrige los errores en el formulario.');
        }
    }

    $car = Cars::find($data['car_id']);
    if ($car->user_id != $data['user_id']) {
        // Si es una solicitud web, redirigir con error
        if ($request->expectsJson()) {
            return response()->json([
                'message' => 'The vehicle does not belong to the specified client.',
                'status' => 400
            ], 400);
        } else {
            return redirect()->back()
                ->with('error', 'El vehículo seleccionado no te pertenece.');
        }
    }
    
    // Crear el servicio
    $service = Service::create($data);

    // Guardar el problema asociado
    \App\Models\Problems::create([
        'service_id' => $service->id,
        'description' => $data['problems'],
    ]);

    // Responder según el tipo de solicitud
    if ($request->expectsJson()) {
        return response()->json([
            'message' => 'Service created successfully',
            'service' => $service->load(['car', 'user']),
        ], 201);
    } else {
        return redirect()->route('user.services.request')
            ->with('success', 'Tu solicitud de servicio ha sido enviada correctamente. Te contactaremos pronto.');
    }
}

    /**
     * Display the specified service
     * 
     * @param  int  $id Service ID to retrieve
     * @return \Illuminate\Http\JsonResponse Service data with car and user info or 404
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
     * Update the specified service
     * 
     * Updates service information with validation.
     * If both car_id and user_id are being changed, validates vehicle ownership.
     * 
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id Service ID to update
     * @return \Illuminate\Http\JsonResponse Updated service data or error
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

        // Validate input data (all fields optional with 'sometimes')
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

        // If both vehicle and client are being changed, verify vehicle ownership
        if (isset($data['car_id']) && isset($data['user_id'])) {
            $car = Cars::find($data['car_id']);
            if ($car->user_id != $data['user_id']) {
                return response()->json([
                    'message' => 'The vehicle does not belong to the specified client.',
                    'status' => 400
                ], 400);
            }
        }

        // Update the service record
        $service->update($data);

        return response()->json([
            'message' => 'Service updated successfully',
            'service' => $service->load(['car', 'user'])
        ], 200);
    }

    /**
     * Remove the specified service from storage
     * 
     * @param  int  $id Service ID to delete
     * @return \Illuminate\Http\JsonResponse Success message or error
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
     * Get services filtered by status
     * 
     * Useful for dashboards to show pending services, services in progress, etc.
     * 
     * @param  string  $status Status to filter by (Pendiente, En proceso, Resuelto)
     * @return \Illuminate\Http\JsonResponse Services with specified status
     */
    public function getByStatus($status){
        $validStatuses = ['Pendiente', 'En proceso', 'Resuelto'];
        
        // Validate status parameter
        if (!in_array($status, $validStatuses)) {
            return response()->json([
                'message' => 'Invalid status. Valid statuses are: ' . implode(', ', $validStatuses),
                'status' => 400
            ], 400);
        }

        // Get services with specified status, most recent first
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
     * Get all services for a specific client
     * 
     * Returns all service requests made by a particular client across all their vehicles.
     * 
     * @param  int  $clientId User ID of the client
     * @return \Illuminate\Http\JsonResponse Client's services
     */
    public function getByClient($clientId){
        $client = User::find($clientId);
        if (!$client) {
            return response()->json([
                'message' => 'Client not found',
                'status' => 404
            ], 404);
        }

        // Get all services for this client, most recent first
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
     * Get all services for a specific vehicle
     * 
     * Returns the service history for a particular vehicle.
     * Useful for tracking maintenance and repair history.
     * 
     * @param  int  $carId Vehicle ID
     * @return \Illuminate\Http\JsonResponse Vehicle's service history
     */
    public function getByCar($carId){
        $car = Cars::with('user')->find($carId);
        if (!$car) {
            return response()->json([
                'message' => 'Car not found',
                'status' => 404
            ], 404);
        }

        // Get all services for this vehicle, most recent first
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
     * Update only the status of a service
     * 
     * Specialized endpoint for updating service status (e.g., from Pendiente to En proceso).
     * Commonly used by mechanics to update progress without modifying other service data.
     * 
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id Service ID to update
     * @return \Illuminate\Http\JsonResponse Updated service with new status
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

        // Validate status value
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

        // Update only the status field
        $service->update(['status' => $data['status']]);

        return response()->json([
            'message' => 'Service status updated successfully',
            'service' => $service->load(['car', 'user'])
        ], 200);
    }
    
    /**
     * Display services assigned to the authenticated mechanic
     * 
     * Shows services that are pending or in progress, which need attention from mechanics
     * 
     * @return \Illuminate\View\View
     */
    public function mechanicServices()
    {
        // Get services that are pending or in progress for mechanics to work on
        $services = Service::with(['car', 'user'])
            ->whereIn('status', ['Pendiente', 'En proceso'])
            ->orderBy('request_date', 'desc')
            ->get();
            
        return view('mechanic.services.index', compact('services'));
    }
}