<?php

namespace App\Livewire\Users;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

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

    public function editUser($userId)
    {
        return redirect()->route('users.edit', $userId);
    }

    public function deleteUser($id)
    {
        $user = User::find($id);
        
        if (!$user) {
            session()->flash('error', 'Usuario no encontrado.');
            return;
        }

        // No permitir que un usuario se elimine a sí mismo
        if ($user->id === Auth::id()) {
            session()->flash('error', 'No puedes eliminarte a ti mismo.');
            return;
        }

        try {
            $user->delete();
            session()->flash('success', 'Usuario eliminado correctamente.');
        } catch (\Exception $e) {
            session()->flash('error', 'Error al eliminar el usuario: ' . $e->getMessage());
        }
    }

    public function render()
    {
        $users = User::query()
            ->when($this->search, function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%')
                      ->orWhere('email', 'like', '%' . $this->search . '%');
            })
            ->when($this->roleFilter, function ($query) {
                $query->where('role', $this->roleFilter);
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('livewire.users.index', compact('users'));
    }
}