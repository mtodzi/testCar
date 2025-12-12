<div>
    <form wire:submit="save" class="my-6 w-full space-y-6">
        <flux:input wire:model="level" :label="__('Lavel Comfort')" type="number" required autofocus autocomplete="lavel" />
        <div>
            @error('lavel') <span class="error">{{ $message }}</span> @enderror
        </div>
        <flux:input wire:model="name" :label="__('Name Comfort')" type="text" required autofocus autocomplete="name" />
        <div>
            @error('name') <span class="error">{{ $message }}</span> @enderror
        </div>
        <div class="flex items-center gap-4">
            <div class="flex items-center justify-end">
                <flux:button variant="primary" type="submit" class="w-full">{{ __('Save') }}</flux:button>
            </div>

            <x-action-message class="me-3" on="profile-updated">
                {{ __('Saved.') }}
            </x-action-message>
        </div>
    </form>
</div>
