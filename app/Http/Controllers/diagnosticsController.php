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

    /**
     * Vista de diagnósticos para mecánicos
     */
    public function mechanicIndex()
    {
        // Verificar permisos
        if (Auth::user()->role !== 'mechanic' && Auth::user()->role !== 'admin') {
            return redirect()->route('dashboard')->with('error', 'No tienes permisos para acceder a esta sección.');
        }

        // Si es mecánico, solo mostrar sus diagnósticos. Si es admin, mostrar todos
        $query = Diagnostics::with(['service.car', 'service.user', 'mechanic']);
        
        if (Auth::user()->role === 'mechanic') {
            $query->where('mechanic_id', Auth::id());
        }
        
        $diagnostics = $query->orderBy('diagnosis_date', 'desc')->get();
        
        return view('mechanic.diagnostics.index', compact('diagnostics'));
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
        // Verificar permisos
        if (Auth::user()->role !== 'mechanic' && Auth::user()->role !== 'admin') {
            return redirect()->back()->with('error', 'No tienes permisos para crear diagnósticos.');
        }

        $request->validate([
            'service_id' => 'required|exists:services,id',
            'mechanic_id' => 'required|exists:users,id',
            'diagnosis' => 'required|string|min:10',
            'estimated_cost' => 'required|numeric|min:0|max:999999.99',
            'status' => 'required|in:En proceso,Resuelto',
        ], [
            'service_id.required' => 'El servicio es obligatorio.',
            'service_id.exists' => 'El servicio seleccionado no existe.',
            'mechanic_id.required' => 'El mecánico es obligatorio.',
            'mechanic_id.exists' => 'El mecánico seleccionado no existe.',
            'diagnosis.required' => 'El diagnóstico es obligatorio.',
            'diagnosis.min' => 'El diagnóstico debe tener al menos 10 caracteres.',
            'estimated_cost.required' => 'El costo estimado es obligatorio.',
            'estimated_cost.numeric' => 'El costo debe ser un número válido.',
            'estimated_cost.min' => 'El costo no puede ser negativo.',
            'estimated_cost.max' => 'El costo excede el límite permitido.',
            'status.required' => 'El estado es obligatorio.',
            'status.in' => 'El estado seleccionado no es válido.',
        ]);

        // Verificar que el mecánico tenga rol correcto
        $mechanic = User::find($request->mechanic_id);
        if ($mechanic && $mechanic->role !== 'mechanic' && $mechanic->role !== 'admin') {
            return redirect()->back()->with('error', 'El usuario seleccionado no es un mecánico.');
        }

        // Verificar que el servicio existe
        $service = Service::find($request->service_id);
        if (!$service) {
            return redirect()->back()->with('error', 'Servicio no encontrado.');
        }

        try {
            $diagnostic = Diagnostics::create([
                'service_id' => $request->service_id,
                'mechanic_id' => $request->mechanic_id,
                'diagnosis' => $request->diagnosis,
                'estimated_cost' => $request->estimated_cost,
                'status' => $request->status,
                'diagnosis_date' => now(),
            ]);

            // Si el diagnóstico se marca como "Resuelto", actualizar el servicio
            if ($request->status === 'Resuelto') {
                $service->update(['status' => 'Resuelto']);
            }

            return redirect()->back()->with('success', 'Diagnóstico creado correctamente.');
            
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error al crear el diagnóstico: ' . $e->getMessage());
        }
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
     * Mostrar el formulario para editar un diagnóstico
     */
    public function edit($id)
    {
        $diagnostic = Diagnostics::with(['service.car', 'mechanic'])->find($id);

        if (!$diagnostic) {
            return redirect()->back()->with('error', 'Diagnóstico no encontrado.');
        }

        // Verificar que solo el mecánico que creó el diagnóstico o un admin pueda editarlo
        if (Auth::user()->role !== 'admin' && 
            Auth::user()->role !== 'mechanic' || 
            (Auth::user()->role === 'mechanic' && Auth::id() !== $diagnostic->mechanic_id)) {
            return redirect()->back()->with('error', 'No tienes permisos para editar este diagnóstico.');
        }

        return view('diagnostics.edit', compact('diagnostic'));
    }

    /**
     * Actualizar un diagnóstico
     */
    public function update(Request $request, $id)
    {
        $diagnostic = Diagnostics::find($id);

        if (!$diagnostic) {
            return redirect()->back()->with('error', 'Diagnóstico no encontrado.');
        }

        // Verificar permisos
        if (Auth::user()->role !== 'admin' && 
            Auth::user()->role !== 'mechanic' || 
            (Auth::user()->role === 'mechanic' && Auth::id() !== $diagnostic->mechanic_id)) {
            return redirect()->back()->with('error', 'No tienes permisos para editar este diagnóstico.');
        }

        $request->validate([
            'diagnosis' => 'required|string|min:10',
            'estimated_cost' => 'required|numeric|min:0|max:999999.99',
            'status' => 'required|in:En proceso,Resuelto',
        ], [
            'diagnosis.required' => 'El diagnóstico es obligatorio.',
            'diagnosis.min' => 'El diagnóstico debe tener al menos 10 caracteres.',
            'estimated_cost.required' => 'El costo estimado es obligatorio.',
            'estimated_cost.numeric' => 'El costo debe ser un número válido.',
            'estimated_cost.min' => 'El costo no puede ser negativo.',
            'estimated_cost.max' => 'El costo excede el límite permitido.',
            'status.required' => 'El estado es obligatorio.',
            'status.in' => 'El estado seleccionado no es válido.',
        ]);

        try {
            $diagnostic->update([
                'diagnosis' => $request->diagnosis,
                'estimated_cost' => $request->estimated_cost,
                'status' => $request->status,
                'updated_at' => now(),
            ]);

            // Si se actualiza a "Resuelto", actualizar el servicio relacionado
            if ($request->status === 'Resuelto') {
                $diagnostic->service->update(['status' => 'Resuelto']);
            }

            return redirect()->back()->with('success', 'Diagnóstico actualizado correctamente.');
            
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error al actualizar el diagnóstico: ' . $e->getMessage());
        }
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