<?php

namespace App\Livewire;

use Livewire\Component;

class Employee extends Component
{
    public function render()
    {
        $employees = \App\Models\Employee::orderBy('created_at', 'desc')->paginate(10);

        return view('livewire.employee', [
            'employees' => $employees
        ]);
    }

    public function editEmployee($id)
    {
        // Logic to edit an employee
        // This could open a modal or redirect to an edit page
        $this->dispatch('edit-employee', ['id' => $id]);
    }   
}
