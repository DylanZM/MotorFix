<?php

namespace App\Livewire\Vehicles;

use Livewire\Component;
use App\Models\Cars;
use Illuminate\Support\Facades\Auth;

class Index extends Component
{
    public function deleteCar($id)
    {
        $car = Cars::where('user_id', Auth::id())->find($id);
        if ($car) {
            $car->delete();
            session()->flash('success', 'Vehículo eliminado correctamente.');
        } else {
            session()->flash('error', 'No se pudo eliminar el vehículo.');
        }
    }

    public function render()
    {
        $cars = Cars::where('user_id', Auth::id())->get();
        return view('livewire.vehicles.index', compact('cars'));
    }
}