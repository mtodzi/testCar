<div>
    <form wire:submit="get_available_cars" class="my-6 w-full space-y-6">
        <h1>{{ __('Order a car for ').$employee->name }}</h1>
        <label>{{ __('Start date') }}</label>
        <input
            type="datetime-local"
            id="meeting-time"
            name="meeting-time"
            min="{{$min}}"
            max="{{$max}}"
            wire:model="start_date"
        />
        <label>{{ __('End date') }}</label>
        <input
            type="datetime-local"
            id="meeting-time"
            name="meeting-time"
            min="{{$min}}"
            max="{{$max}}"
            wire:model="end_date"
        />
        <div class="flex items-center gap-4">
            <div class="flex items-center justify-end">
                <flux:button variant="primary" type="submit" class="w-full">{{ __('Get available cars') }}</flux:button>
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
                    {{ __('Name') }}
                </th>
                <th scope="col" class="px-6 py-3 font-medium">
                    {{ __('Action') }}
                </th>
            </tr>
        </thead>
        <tbody>
            @foreach ($cars as $car)
                <tr class="odd:bg-neutral-primary even:bg-neutral-secondary-soft border-b border-default">
                    <th scope="row" class="px-6 py-4 font-medium text-heading whitespace-nowrap">
                        {{$car->id}}
                    </th>
                    <th scope="row" class="px-6 py-4 font-medium text-heading whitespace-nowrap">
                        {{$car->name}}
                    </th>
                    <td class="px-6 py-4">
                         <button
                            type="button"
                            class="text-white bg-brand box-border border border-transparent hover:bg-brand-strong focus:ring-4 focus:ring-brand-medium shadow-xs font-medium leading-5 rounded-base text-sm px-4 py-2.5 focus:outline-none"
                            wire:click="save({{ $car->id }})"
                        >
                            Add
                        </button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
</div>
