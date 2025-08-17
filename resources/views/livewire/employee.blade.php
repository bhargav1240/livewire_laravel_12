<div>
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-lg font-semibold">Employees</h2>
        <livewire:create-employee />
        <livewire:edit-employee />
    </div>

    <table class="table-auto w-full">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Salary</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($employees as $employee)
            <tr>
                <td>{{ $employee->name }}</td>
                <td>{{ $employee->email }}</td>
                <td>{{ $employee->phone }}</td>
                <td>${{ number_format($employee->salary, 2) }}</td>
                <td>{{ ucfirst($employee->status) }}</td>
                <td class="flex space-x-2">
                    <button wire:click="editEmployee({{ $employee->id }})" class="p-3 rounded bg-yellow-400">Edit</button>
                    <button wire:click="delete({{ $employee->id }})" class="p-3 rounded bg-red-400">Delete</button>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="mt-4">
        {{ $employees->links() }} <!-- Pagination links -->
    </div>

    @session('message')
    <div
        x-data="{ show: true }"
        x-show="show"
        x-init="setTimeout(() => show = false, 3000)"
        class="fixed top-5 right-5 z-50 bg-green-500 text-white px-4 py-2 rounded shadow-lg"
        role="alert"
        class="alert alert-success">
        {{ session('message') }}
    </div>
    @endsession
</div>