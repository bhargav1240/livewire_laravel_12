<?php

namespace App\Livewire;

use Flux\Flux;
use Livewire\Component;

class CreateEmployee extends Component
{

    public $name;
    public $email;
    
    protected function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:employees,email',
            // Add other validation rules as needed
        ];
    }

    public function createEmployee()
    {
        $this->validate();

        \App\Models\Employee::create([
            'name' => $this->name,
            'email' => $this->email,
            // Add other fields as needed
        ]);

        session()->flash('message', 'Employee created successfully.');

        // Reset form fields
        $this->reset();
        Flux::modal('create-employee')->close(); // Assuming you are using a modal for the form

        $this->redirect(route('employees')); // Redirect to the employee list after creation
    }



    public function render()
    {
        return view('livewire.create-employee');
    }
}
