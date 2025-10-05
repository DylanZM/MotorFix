<?php
namespace App\Livewire\Services;

use Livewire\Component;
use App\Models\User;
use App\Models\Car;
use App\Models\Service;

class Edit extends Component
{
    public $service;
    public $user_id;
    public $car_id;
    public $request_date;
    public $status;

    public function mount(Service $service)
    {
        $this->service = $service;
        $this->user_id = $service->user_id;
        $this->car_id = $service->car_id;
        $this->request_date = $service->request_date;
        $this->status = $service->status;
    }

    public function render()
    {
        $users = User::all();
        // $cars = Car::all();
        return view('livewire.services.edit', compact('users', 'cars'));
    }

    public function update()
    {
        $this->validate([
            'user_id' => 'required|exists:users,id',
            'car_id' => 'required|exists:cars,id',
            'request_date' => 'required|date',
            'status' => 'required|string',
        ]);

        $this->service->update([
            'user_id' => $this->user_id,
            'car_id' => $this->car_id,
            'request_date' => $this->request_date,
            'status' => $this->status,
        ]);

        session()->flash('success', 'Solicitud actualizada correctamente.');
        return redirect()->route('services.index');
    }
}