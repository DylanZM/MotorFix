<?php

namespace App\Livewire\Users;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\User;
use App\Models\Cars;

class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $roleFilter = '';

    protected $queryString = ['search', 'roleFilter'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingRoleFilter()
    {
        $this->resetPage();
    }

    public function deleteCar($id)
    {
        $car = Cars::where('user_id', auth()->id())->find($id);
        if ($car) {
            $car->delete();
            session()->flash('success', 'Vehículo eliminado correctamente.');
        } else {
            session()->flash('error', 'No se pudo eliminar el vehículo.');
        }
    }

    public function render()
    {
        $cars = Cars::where('user_id', auth()->id())->get();
        return view('user.vehicles.index', compact('cars'));
    }
}