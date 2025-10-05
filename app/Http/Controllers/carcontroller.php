<?php


namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cars;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;

class carcontroller extends Controller
{
    // Mostrar formulario de registro
    public function create()
    {
        return view('user.vehicles.create');
    }

    // Guardar vehículo
    public function store(Request $request)
    {
        $data = $request->all();
        $data['user_id'] = Auth::id();

        $validator = Validator::make($data, [
            'user_id' => 'required|exists:users,id',
            'brand' => 'required|string|max:50',
            'model' => 'required|string|max:50',
            'year' => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'license_plate' => 'required|string|max:20|unique:cars',
            'observations' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        Cars::create($data);

        return redirect()->route('user.vehicles')->with('success', 'Vehículo creado correctamente.');
    }

    // Listar vehículos del usuario
    public function getMyCars()
    {
        $cars = Cars::where('user_id', Auth::id())->get();
        return view('user.vehicles.index', compact('cars'));
    }

    // Mostrar formulario de edición
    public function edit($id)
    {
        $car = Cars::where('user_id', Auth::id())->findOrFail($id);
        return view('user.vehicles.edit', compact('car'));
    }

    // Actualizar vehículo
    public function update(Request $request, $id)
    {
        $car = Cars::where('user_id', Auth::id())->findOrFail($id);

        $validator = Validator::make($request->all(), [
            'brand' => 'required|string|max:50',
            'model' => 'required|string|max:50',
            'year' => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'license_plate' => 'required|string|max:20|unique:cars,license_plate,' . $id,
            'observations' => 'nullable|string'
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $car->update($request->all());

        return redirect()->route('user.vehicles')->with('success', 'Vehículo actualizado correctamente.');
    }

    // Eliminar vehículo
    public function destroy($id)
    {
        $car = Cars::where('user_id', Auth::id())->findOrFail($id);
        $car->delete();

        return redirect()->route('user.vehicles')->with('success', 'Vehículo eliminado correctamente.');
    }
}