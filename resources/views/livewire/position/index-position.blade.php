<div>
<div class="relative overflow-x-auto bg-neutral-primary-soft shadow-xs rounded-base border border-default">
    <table class="w-full text-sm text-left rtl:text-right text-body">
        <thead class="bg-neutral-secondary-soft border-b border-default">
            <tr>
                <th scope="col" class="px-6 py-3 font-medium">
                    {{ __('ID') }}
                </th>
                <th scope="col" class="px-6 py-3 font-medium">
                    {{ __('Positions') }}
                </th>
                <th scope="col" class="px-6 py-3 font-medium">
                    {{ __('Action') }}
                </th>
            </tr>
        </thead>
        <tbody>
            @foreach ($positions as $position)
                <tr class="odd:bg-neutral-primary even:bg-neutral-secondary-soft border-b border-default">
                    <th scope="row" class="px-6 py-4 font-medium text-heading whitespace-nowrap">
                        {{$position->id}}
                    </th>
                    <th scope="row" class="px-6 py-4 font-medium text-heading whitespace-nowrap">
                        {{$position->name}}
                    </th>
                    <td class="px-6 py-4">
                        <a href="{{route('position.update',['id'=>$position->id])}}" class="font-medium text-fg-brand hover:underline">Edit</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="m-2 flex space-x-2">
        {{$positions->links()}}
    </div>
</div>
</div>
