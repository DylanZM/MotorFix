<?php
namespace App\Livewire\Services;

use Livewire\Component;
use App\Models\User;
use App\Models\Car;
use App\Models\Service;

class Create extends Component
{
    public $user_id;
    public $car_id;
    public $request_date;
    public $status = 'Pendiente';

    public function render()
    {
        $users = User::all();
        // $cars = Car::all();
        return view('livewire.services.create', compact('users', 'cars'));
    }

    public function save()
    {
        $this->validate([
            'user_id' => 'required|exists:users,id',
            'car_id' => 'required|exists:cars,id',
            'request_date' => 'required|date',
            'status' => 'required|string',
        ]);

        Service::create([
            'user_id' => $this->user_id,
            'car_id' => $this->car_id,
            'request_date' => $this->request_date,
            'status' => $this->status,
        ]);

        session()->flash('success', 'Solicitud creada correctamente.');
        return redirect()->route('services.index');
    }


    
}