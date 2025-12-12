<div>
    <form wire:submit="save" class="my-6 w-full space-y-6">
        <flux:input wire:model="name" :label="__('Name Position')" type="text" required autofocus autocomplete="name" />
        <div>
            @error('name') <span class="error">{{ $message }}</span> @enderror
        </div>
        <div class="flex items-center gap-4">
            <div class="flex items-center justify-end">
                <flux:button variant="primary" type="submit" class="w-full">{{ __('Update') }}</flux:button>
            </div>
        </div>
    </form>
</div>
