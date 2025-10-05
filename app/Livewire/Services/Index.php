<?php
namespace App\Livewire\Services;

use Livewire\Component;
use App\Models\Service;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public function render()
    {
        $services = Service::paginate(10);
        return view('livewire.services.index', compact('services'));
    }
}