<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\User;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Layout;

#[Layout('layouts.materialize')]
class Users extends Component
{
    public $users, $name, $email, $password, $role, $user_id;
    public $isOpen = 0;

    public function render()
    {
        if (!auth()->user()->isAdmin()) {
            abort(403, 'No tienes permisos para ver esta página.');
        }

        $this->users = User::all();
        return view('livewire.users');
    }

    public function create()
    {
        $this->resetInputFields();
        $this->openModal();
    }

    public function openModal()
    {
        $this->isOpen = true;
    }

    public function closeModal()
    {
        $this->isOpen = false;
        $this->resetInputFields();
    }

    private function resetInputFields()
    {
        $this->name = '';
        $this->email = '';
        $this->password = '';
        $this->role = 'user';
        $this->user_id = '';
    }

    public function store()
    {
        $this->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'role' => 'required',
        ]);

        User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => bcrypt($this->password),
            'role' => $this->role,
        ]);

        session()->flash('message', 'Usuario creado exitosamente.');

        $this->closeModal();
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        $this->user_id = $id;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->role = $user->role;
        // Password left blank intentionally unless changing
        $this->openModal();
    }

    public function update()
    {
        $this->validate([
            'name' => 'required',
            'email' => ['required', 'email', Rule::unique('users')->ignore($this->user_id)],
            'role' => 'required',
        ]);

        $user = User::find($this->user_id);
        
        $data = [
            'name' => $this->name,
            'email' => $this->email,
            'role' => $this->role,
        ];

        if ($this->password) {
            $data['password'] = bcrypt($this->password);
        }

        $user->update($data);

        session()->flash('message', 'Usuario actualizado exitosamente.');

        $this->closeModal();
    }

    public function delete($id)
    {
        try {
            if ($id == auth()->id()) {
                session()->flash('error', 'No puedes eliminar tu propia cuenta.');
                return;
            }
            User::find($id)->delete();
            session()->flash('message', 'Usuario eliminado exitosamente.');
        } catch (\Exception $e) {
            session()->flash('error', 'Error al eliminar usuario: ' . $e->getMessage());
        }
    }
}
