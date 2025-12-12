<div>
<div class="relative overflow-x-auto bg-neutral-primary-soft shadow-xs rounded-base border border-default">
    <table class="w-full text-sm text-left rtl:text-right text-body">
        <thead class="bg-neutral-secondary-soft border-b border-default">
            <tr>
                <th scope="col" class="px-6 py-3 font-medium">
                    {{ __('ID') }}
                </th>
                <th scope="col" class="px-6 py-3 font-medium">
                    {{ __('Lavel') }}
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
            @foreach ($comforts as $comfort)
                <tr class="odd:bg-neutral-primary even:bg-neutral-secondary-soft border-b border-default">
                    <th scope="row" class="px-6 py-4 font-medium text-heading whitespace-nowrap">
                        {{$comfort->id}}
                    </th>
                    <th scope="row" class="px-6 py-4 font-medium text-heading whitespace-nowrap">
                        {{$comfort->level}}
                    </th>
                    <th scope="row" class="px-6 py-4 font-medium text-heading whitespace-nowrap">
                        {{$comfort->name}}
                    </th>
                    <td class="px-6 py-4">
                        <a href="{{route('comforts.update',['id'=>$comfort->id])}}" class="font-medium text-fg-brand hover:underline">Edit</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="m-2 flex space-x-2">
        {{$comforts->links()}}
    </div>
</div>
</div>
