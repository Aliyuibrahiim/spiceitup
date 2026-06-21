<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\WithPagination;

class AdminManager extends Component
{
    use WithPagination;

    public $name = '';
    public $email = '';
    public $password = '';
    public $role = 'admin'; // 'admin' or 'super_admin'
    
    public $editingAdminId = null;
    public $isModalOpen = false;
    public $search = '';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function openModal()
    {
        $this->resetInputFields();
        $this->isModalOpen = true;
    }

    public function closeModal()
    {
        $this->isModalOpen = false;
        $this->resetInputFields();
    }

    private function resetInputFields()
    {
        $this->name = '';
        $this->email = '';
        $this->password = '';
        $this->role = 'admin';
        $this->editingAdminId = null;
        $this->resetValidation();
    }

    public function save()
    {
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email' . ($this->editingAdminId ? ',' . $this->editingAdminId : ''),
            'role' => 'required|in:admin,super_admin',
        ];

        if (!$this->editingAdminId) {
            $rules['password'] = 'required|min:8';
        } else {
            $rules['password'] = 'nullable|min:8';
        }

        $this->validate($rules);

        $data = [
            'name' => $this->name,
            'email' => $this->email,
            'role' => $this->role,
        ];

        if ($this->password) {
            $data['password'] = Hash::make($this->password);
        }

        User::updateOrCreate(['id' => $this->editingAdminId], $data);

        $this->closeModal();
        session()->flash('message', $this->editingAdminId ? 'Admin updated successfully.' : 'Admin created successfully.');
    }

    public function edit($id)
    {
        $admin = User::findOrFail($id);
        $this->editingAdminId = $id;
        $this->name = $admin->name;
        $this->email = $admin->email;
        $this->role = $admin->role;
        // Password left blank for security; only update if user types a new one
        $this->isModalOpen = true;
    }

    public function delete($id)
    {
        if (auth()->id() == $id) {
            session()->flash('error', 'You cannot delete yourself.');
            return;
        }
        
        User::findOrFail($id)->delete();
        session()->flash('message', 'Admin deleted successfully.');
    }

    public function render()
    {
        // Only show admins and super admins
        $admins = User::whereIn('role', ['admin', 'super_admin'])
            ->when($this->search, function($query) {
                $query->where(function($q) {
                    $q->where('name', 'like', '%'.$this->search.'%')
                      ->orWhere('email', 'like', '%'.$this->search.'%');
                });
            })
            ->latest()
            ->paginate(10);

        return view('livewire.admin.admin-manager', compact('admins'))->layout('components.layouts.app');
    }
}
