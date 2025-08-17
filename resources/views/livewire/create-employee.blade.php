<div>
    <flux:modal.trigger name="create-employee" class="mb-4">
        <flux:button>Create Employee</flux:button>
    </flux:modal.trigger>

    <flux:modal name="create-employee" class="mb-4" class="md:w-96">
        <div class="space-y-6">
            <div>
                <flux:heading size="lg">Create Employee</flux:heading>
            </div>

            <flux:input label="Name" placeholder="Enter employee name" wire:model.defer="name" />

            <flux:input label="Email" type="email" placeholder="Enter employee email" wire:model.defer="email" />
            

            <div class="flex">
                <flux:spacer />

                <flux:button type="button" wire:click="$emit('closeModal')">Cancel</flux:button>
                <flux:button type="submit" wire:click="createEmployee">Create</flux:button>
            </div>
        </div>
    </flux:modal>
</div>