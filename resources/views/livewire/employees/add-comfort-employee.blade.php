<div>
<form wire:submit="save" class="my-6 w-full space-y-6">
    <span>{{ $employee->name }}</span>

    <flux:select
        wire:model="comfort_id"
        :label="__('Comforts')"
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
<div class="relative overflow-x-auto bg-neutral-primary-soft shadow-xs rounded-base border border-default">
    <table class="w-full text-sm text-left rtl:text-right text-body">
        <thead class="bg-neutral-secondary-soft border-b border-default">
            <tr>
                <th scope="col" class="px-6 py-3 font-medium">
                    {{ __('ID') }}
                </th>
                <th scope="col" class="px-6 py-3 font-medium">
                    {{ __('Name Employee') }}
                </th>
                <th scope="col" class="px-6 py-3 font-medium">
                    {{ __('Comforts') }}
                </th>
                <th scope="col" class="px-6 py-3 font-medium">
                    {{ __('Action') }}
                </th>
            </tr>
        </thead>
        <tbody>
            @foreach ($user_comforts as $user_comfort)
                <tr class="odd:bg-neutral-primary even:bg-neutral-secondary-soft border-b border-default">
                    <th scope="row" class="px-6 py-4 font-medium text-heading whitespace-nowrap">
                        {{$user_comfort->id}}
                    </th>
                    <th scope="row" class="px-6 py-4 font-medium text-heading whitespace-nowrap">
                        {{$user_comfort->user->name}}
                    </th>
                    <th scope="row" class="px-6 py-4 font-medium text-heading whitespace-nowrap">
                        {{$user_comfort->comfort->name}}
                    </th>
                    <td class="px-6 py-4">
                        <button
                            type="button"
                            wire:click="delete({{ $user_comfort->id }})"
                            wire:confirm="Are you sure you want to remove the car's comfort level?"
                        >
                            Delete
                        </button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="m-2 flex space-x-2">
        {{$user_comforts->links()}}
    </div>
</div>
