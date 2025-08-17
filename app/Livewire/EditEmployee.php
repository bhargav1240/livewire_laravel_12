<?php

namespace App\Livewire;

use Flux\Flux;
use Livewire\Component;
use Livewire\Attributes\On;

class EditEmployee extends Component
{
    public $employeeId;
    public $name;
    public $email;
    
    #[On('edit-employee')]

    public function editEmployee($id)
    {
        $employee = \App\Models\Employee::findOrFail($id)->first();
        $this->employeeId = $employee->id;
        $this->name = $employee->name;
        $this->email = $employee->email;
        
        Flux::modal('edit-employee')->show(); // Assuming you are using a modal for the form
    }

    public function updateEmployee()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:employees,email,' . $this->employeeId,
        ]);

        \App\Models\Employee::where('id', $this->employeeId)->update([
            'name' => $this->name,
            'email' => $this->email,
        ]);

        session()->flash('message', 'Employee updated successfully.');

        // Reset form fields
        $this->reset();
        Flux::modal('edit-employee')->close(); // Close the modal after updating

        $this->redirect(route('employees')); // Redirect to the employee list after update
    }
    
    public function render()
    {
        return view('livewire.edit-employee');
    }
}
