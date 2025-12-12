<div>
    <form wire:submit="save" class="my-6 w-full space-y-6">
        <flux:input wire:model="name" :label="__('Name Employee')" type="text" required autofocus autocomplete="name" />
        <div>
            @error('name') <span class="error">{{ $message }}</span> @enderror
        </div>
        <flux:input wire:model="email" :label="__('Email')" type="email" required autofocus autocomplete="email" />
        <div>
            @error('email') <span class="error">{{ $message }}</span> @enderror
        </div>
        <flux:input
            wire:model="password"
            :label="__('New password')"
            type="password"
            required
            autocomplete="new-password"
        />
        <div>
            @error('password') <span class="error">{{ $message }}</span> @enderror
        </div>
        <flux:input
            wire:model="password_confirmation"
            :label="__('Confirm Password')"
            type="password"
            required
            autocomplete="new-password"
        />
        <div>
            @error('password_confirmation') <span class="error">{{ $message }}</span> @enderror
        </div>
        <flux:select
            wire:model="position_id"
            :label="__('Position')"
        >
            @foreach ($positions as $position)
                <flux:select.option value="{{ $position['id'] }}">{{ $position['name'] }}</flux:select.option>
            @endforeach
        </flux:select>
        <div class="flex items-center gap-4">
            <div class="flex items-center justify-end">
                <flux:button variant="primary" type="submit" class="w-full">{{ __('Save') }}</flux:button>
            </div>
        </div>
    </form>
</div>
