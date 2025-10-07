<?php
namespace App\Livewire\Services;

use Livewire\Component;
use App\Models\Service;

class Index extends Component
{
    public $search = '';


    public function deleteService($id)
    {
        $service = Service::find($id);

        if ($service) {
            $service->delete();
            session()->flash('success', 'Servicio eliminado correctamente.');
        } else {
            session()->flash('error', 'No se pudo eliminar el servicio.');
        }
    }








 public function render()
{
    $services = Service::with(['car', 'user', 'problem'])
        ->when($this->search, function ($query) {
            $searchLower = strtolower($this->search);
            $query->whereHas('user', function ($q) use ($searchLower) {
                $q->whereRaw('LOWER(name) LIKE ?', ["%{$searchLower}%"]);
            })
            ->orWhereHas('car', function ($q) use ($searchLower) {
                $q->whereRaw('LOWER(license_plate) LIKE ?', ["%{$searchLower}%"]);
            });
        })
        ->orderBy('request_date', 'desc')
        ->paginate(10); // <--- Cambia get() por paginate(10)

    return view('livewire.services.index', [
        'services' => $services,
        'search' => $this->search,
    ]);
}
}