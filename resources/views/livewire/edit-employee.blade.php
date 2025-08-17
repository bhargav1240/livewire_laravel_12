<div>
    <flux:modal name="edit-employee" class="mb-4" class="md:w-96">
        <div class="space-y-6">
            <div>
                <flux:heading size="lg">Edit Employee</flux:heading>
            </div>

            <flux:input label="Name" placeholder="Enter employee name" wire:model.defer="name" />

            <flux:input label="Email" type="email" placeholder="Enter employee email" wire:model.defer="email" />
            

            <div class="flex">
                <flux:spacer />

                <flux:button type="submit" wire:click="updateEmployee">Update</flux:button>
            </div>
        </div>
    </flux:modal>
</div>