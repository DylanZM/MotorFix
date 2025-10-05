<?php


namespace App\Livewire\Users;

use Livewire\Component;
use App\Models\User;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $roleFilter = '';

    // Para eliminar
    public $showDeleteModal = false;
    public $userToDelete = null;

    protected $queryString = ['search', 'roleFilter'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingRoleFilter()
    {
        $this->resetPage();
    }

    // Método para editar
    public function editUser($userId)
    {
        return redirect()->route('users.edit', $userId);
    }

    // Métodos para eliminar
    public function confirmDelete($userId)
    {
        $this->userToDelete = User::find($userId);
        $this->showDeleteModal = true;
    }

public function deleteUser($userId)
{
    $user = User::find($userId);
    if ($user) {
        if ($user->id === auth()->id()) {
            session()->flash('error', 'No puedes eliminar tu propio usuario.');
            return;
        }
        $user->delete();
        session()->flash('success', 'Usuario eliminado correctamente.');
    }
}

    public function closeDeleteModal()
    {
        $this->showDeleteModal = false;
        $this->userToDelete = null;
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
            ->paginate(10);

        return view('livewire.users.index', compact('users'));
    }
}