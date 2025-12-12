<div>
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
                    {{ __('Email') }}
                </th>
                 <th scope="col" class="px-6 py-3 font-medium">
                    {{ __('Position') }}
                </th>
                <th scope="col" class="px-6 py-3 font-medium">
                    {{ __('Action') }}
                </th>
            </tr>
        </thead>
        <tbody>
            @foreach ($employees as $employee)
                <tr class="odd:bg-neutral-primary even:bg-neutral-secondary-soft border-b border-default">
                    <th scope="row" class="px-6 py-4 font-medium text-heading whitespace-nowrap">
                        {{$employee->id}}
                    </th>
                    <th scope="row" class="px-6 py-4 font-medium text-heading whitespace-nowrap">
                        {{$employee->name}}
                    </th>
                    <th scope="row" class="px-6 py-4 font-medium text-heading whitespace-nowrap">
                        {{$employee->email}}
                    </th>
                    <th scope="row" class="px-6 py-4 font-medium text-heading whitespace-nowrap">
                        {{is_null($employee->position_id)?"NOT":$employee->position->name}}
                    </th>
                    <th>
                        @foreach ($employee->userComforts as $comfort)
                            <flux:badge variant="solid" color="blue">{{$comfort->comfort->name}}</flux:badge>
                        @endforeach
                    </th>
                    <td class="px-6 py-4">
                        <a href="{{route('employees.update',['id'=>$employee->id])}}" class="font-medium text-fg-brand hover:underline">Edit</a>
                        <a href="{{route('employees.add_comfort',['id'=>$employee->id])}}" class="font-medium text-fg-brand hover:underline">Add Comfort</a>
                        <a href="{{route('employees.application_car',['id'=>$employee->id])}}" class="font-medium text-fg-brand hover:underline">Add Application Car</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="m-2 flex space-x-2">
        {{$employees->links()}}
    </div>
</div>
</div>
