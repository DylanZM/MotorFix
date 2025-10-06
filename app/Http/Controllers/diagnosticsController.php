<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Diagnostics;
use App\Models\Service;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class diagnosticsController extends Controller
{
    /**
     * Obtener todos los diagnósticos con estadísticas
     */
    public function index()
    {
        $diagnostics = Diagnostics::with(['service.car', 'service.user', 'mechanic'])
            ->orderBy('diagnosis_date', 'desc')
            ->get();
        
        return response()->json([
            'diagnostics' => $diagnostics,
            'total' => $diagnostics->count(),
            'in_progress' => $diagnostics->where('status', 'En proceso')->count(),
            'resolved' => $diagnostics->where('status', 'Resuelto')->count(),
            'total_estimated_cost' => $diagnostics->sum('estimated_cost'),
        ], 200);
    }


   public function create($service_id)
{
    // Busca el servicio por ID
    $service = \App\Models\Service::findOrFail($service_id);

    // Retorna la vista para crear diagnóstico, pasando el servicio
    return view('diagnostics.create', compact('service'));
}

    /**
     * Crear un nuevo diagnóstico
     */
    public function store(Request $request)
    {
        $data = $request->json()->all() ?: $request->all();
        
        // Si no especifica fecha, usar la actual
        if (!isset($data['diagnosis_date'])) {
            $data['diagnosis_date'] = now();
        }

        // Si no especifica estado, usar 'En proceso'
        if (!isset($data['status'])) {
            $data['status'] = 'En proceso';
        }

        $validator = Validator::make($data, [
            'service_id' => 'required|exists:services,id',
            'mechanic_id' => 'required|exists:users,id',
            'diagnosis' => 'required|string|min:10',
            'estimated_cost' => 'nullable|numeric|min:0|max:999999.99',
            'status' => 'in:En proceso,Resuelto',
            'diagnosis_date' => 'sometimes|date'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'status' => 400,
                'errors' => $validator->errors()
            ], 400);
        }

        // Verificar que el mecánico tenga rol correcto
        $mechanic = User::find($data['mechanic_id']);
        if ($mechanic && $mechanic->role !== 'mechanic' && $mechanic->role !== 'admin') {
            return response()->json([
                'message' => 'The specified user is not a mechanic',
                'status' => 400
            ], 400);
        }

        // Verificar que el servicio existe y obtener información relacionada
        $service = Service::with(['car', 'user'])->find($data['service_id']);
        if (!$service) {
            return response()->json([
                'message' => 'Service not found',
                'status' => 404
            ], 404);
        }

        $diagnostic = Diagnostics::create($data);
        $diagnostic->load(['service.car', 'service.user', 'mechanic']);

        // Si el diagnóstico se marca como "Resuelto", actualizar el servicio
        if ($data['status'] === 'Resuelto') {
            $service->update(['status' => 'Resuelto']);
        }

        return response()->json([
            'message' => 'Diagnostic created successfully',
            'diagnostic' => $diagnostic
        ], 201);
    }

    /**
     * Obtener un diagnóstico específico
     */
    public function show($id)
    {
        $diagnostic = Diagnostics::with(['service.car', 'service.user', 'mechanic'])->find($id);

        if (!$diagnostic) {
            return response()->json([
                'message' => 'Diagnostic not found',
                'status' => 404
            ], 404);
        }

        return response()->json([
            'diagnostic' => $diagnostic
        ], 200);
    }

    /**
     * Actualizar un diagnóstico
     */
    public function update(Request $request, $id)
    {
        $diagnostic = Diagnostics::find($id);

        if (!$diagnostic) {
            return response()->json([
                'message' => 'Diagnostic not found',
                'status' => 404
            ], 404);
        }

        $data = $request->json()->all() ?: $request->all();

        $validator = Validator::make($data, [
            'service_id' => 'sometimes|exists:services,id',
            'mechanic_id' => 'sometimes|exists:users,id',
            'diagnosis' => 'sometimes|string|min:10',
            'estimated_cost' => 'sometimes|numeric|min:0|max:999999.99',
            'status' => 'sometimes|in:En proceso,Resuelto',
            'diagnosis_date' => 'sometimes|date'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'status' => 400,
                'errors' => $validator->errors()
            ], 400);
        }

        // Verificar mecánico si se está actualizando
        if (isset($data['mechanic_id'])) {
            $mechanic = User::find($data['mechanic_id']);
            if ($mechanic && $mechanic->role !== 'mechanic' && $mechanic->role !== 'admin') {
                return response()->json([
                    'message' => 'The specified user is not a mechanic',
                    'status' => 400
                ], 400);
            }
        }

        $diagnostic->update($data);

        // Si se actualiza a "Resuelto", actualizar el servicio relacionado
        if (isset($data['status']) && $data['status'] === 'Resuelto') {
            $diagnostic->service->update(['status' => 'Resuelto']);
        }

        return response()->json([
            'message' => 'Diagnostic updated successfully',
            'diagnostic' => $diagnostic->load(['service.car', 'service.user', 'mechanic'])
        ], 200);
    }

    /**
     * Eliminar un diagnóstico
     */
    public function destroy($id)
    {
        $diagnostic = Diagnostics::find($id);

        if (!$diagnostic) {
            return response()->json([
                'message' => 'Diagnostic not found',
                'status' => 404
            ], 404);
        }

        $diagnostic->delete();

        return response()->json([
            'message' => 'Diagnostic deleted successfully'
        ], 200);
    }

    /**
     * Obtener diagnósticos por estado
     */
    public function getByStatus($status)
    {
        $validStatuses = ['En proceso', 'Resuelto'];
        
        if (!in_array($status, $validStatuses)) {
            return response()->json([
                'message' => 'Invalid status',
                'status' => 400,
                'valid_statuses' => $validStatuses
            ], 400);
        }

        $diagnostics = Diagnostics::with(['service.car', 'service.user', 'mechanic'])
            ->where('status', $status)
            ->orderBy('diagnosis_date', 'desc')
            ->get();

        return response()->json([
            'diagnostics' => $diagnostics,
            'status_filter' => $status,
            'count' => $diagnostics->count()
        ], 200);
    }

    /**
     * Obtener diagnósticos por mecánico
     */
    public function getByMechanic($mechanicId)
    {
        $mechanic = User::find($mechanicId);
        
        if (!$mechanic) {
            return response()->json([
                'message' => 'Mechanic not found',
                'status' => 404
            ], 404);
        }

        if ($mechanic->role !== 'mechanic' && $mechanic->role !== 'admin') {
            return response()->json([
                'message' => 'User is not a mechanic',
                'status' => 400
            ], 400);
        }

        $diagnostics = Diagnostics::with(['service.car', 'service.user', 'mechanic'])
            ->where('mechanic_id', $mechanicId)
            ->orderBy('diagnosis_date', 'desc')
            ->get();

        return response()->json([
            'diagnostics' => $diagnostics,
            'mechanic' => $mechanic->only(['id', 'name', 'email']),
            'count' => $diagnostics->count(),
            'statistics' => [
                'total' => $diagnostics->count(),
                'in_progress' => $diagnostics->where('status', 'En proceso')->count(),
                'resolved' => $diagnostics->where('status', 'Resuelto')->count(),
                'total_estimated_cost' => $diagnostics->sum('estimated_cost'),
            ]
        ], 200);
    }

    /**
     * Obtener diagnósticos por servicio
     */
    public function getByService($serviceId)
    {
        $service = Service::with(['car', 'user'])->find($serviceId);
        
        if (!$service) {
            return response()->json([
                'message' => 'Service not found',
                'status' => 404
            ], 404);
        }

        $diagnostics = Diagnostics::with(['mechanic'])
            ->where('service_id', $serviceId)
            ->orderBy('diagnosis_date', 'desc')
            ->get();

        return response()->json([
            'diagnostics' => $diagnostics,
            'service' => $service,
            'count' => $diagnostics->count()
        ], 200);
    }

    /**
     * Obtener diagnósticos por cliente
     */
    public function getByClient($clientId)
    {
        $client = User::find($clientId);
        
        if (!$client) {
            return response()->json([
                'message' => 'Client not found',
                'status' => 404
            ], 404);
        }

        $diagnostics = Diagnostics::with(['service.car', 'mechanic'])
            ->whereHas('service', function($query) use ($clientId) {
                $query->where('user_id', $clientId);
            })
            ->orderBy('diagnosis_date', 'desc')
            ->get();

        return response()->json([
            'diagnostics' => $diagnostics,
            'client' => $client->only(['id', 'name', 'email']),
            'count' => $diagnostics->count()
        ], 200);
    }


    public function userDiagnostics()
    {
    $diagnostics = \App\Models\Diagnostics::with(['service.car', 'service', 'mechanic'])
        ->whereHas('service', function($q) {
            $q->where('user_id', Auth::id());
        })
        ->orderBy('diagnosis_date', 'desc')
        ->get();

    return view('diagnostics.index', compact('diagnostics'));
    }


    /**
     * Actualizar solo el estado de un diagnóstico
     */
    public function updateStatus(Request $request, $id)
    {
        $diagnostic = Diagnostics::find($id);

        if (!$diagnostic) {
            return response()->json([
                'message' => 'Diagnostic not found',
                'status' => 404
            ], 404);
        }

        $data = $request->json()->all() ?: $request->all();

        $validator = Validator::make($data, [
            'status' => 'required|in:En proceso,Resuelto'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation failed',
                'status' => 400,
                'errors' => $validator->errors()
            ], 400);
        }

        $diagnostic->update(['status' => $data['status']]);

        // Si se marca como resuelto, actualizar el servicio relacionado
        if ($data['status'] === 'Resuelto') {
            $diagnostic->service->update(['status' => 'Resuelto']);
        }

        return response()->json([
            'message' => 'Diagnostic status updated successfully',
            'diagnostic' => $diagnostic->load(['service.car', 'service.user', 'mechanic'])
        ], 200);
    }
}