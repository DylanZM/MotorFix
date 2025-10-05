<?php


namespace App\Livewire\Users;

use Livewire\Component;
use App\Models\User;

class Edit extends Component
{
    public $user;
    public $name;
    public $email;
    public $role;

    public function mount(User $user)
    {
        $this->user = $user;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->role = $user->role;
    }

    public function updateUser()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $this->user->id,
            'role' => 'required|in:admin,mechanic,user',
        ]);

        $this->user->update([
            'name' => $this->name,
            'email' => $this->email,
            'role' => $this->role,
        ]);

        session()->flash('success', 'Usuario actualizado correctamente.');
        return redirect()->route('users.index');
    }

    public function render()
    {
        return view('livewire.users.edit');
    }
}