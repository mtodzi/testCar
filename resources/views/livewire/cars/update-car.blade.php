<div>
     <form wire:submit="save" class="my-6 w-full space-y-6">
        <flux:input wire:model="name" :label="__('Name Car')" type="text" required autofocus autocomplete="name" />
        <div>
            @error('name') <span class="error">{{ $message }}</span> @enderror
        </div>
        <flux:select
            wire:model="comfort_id"
            :label="__('Comfort')"
        >
            @foreach ($comforts as $comfort)
                <flux:select.option value="{{ $comfort['id'] }}">{{ $comfort['name'] }}</flux:select.option>
            @endforeach
        </flux:select>
        <div class="flex items-center gap-4">
            <div class="flex items-center justify-end">
                <flux:button variant="primary" type="submit" class="w-full">{{ __('Save') }}</flux:button>
            </div>
        </div>
    </form>
</div>
