<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Permission') }}
            </h2>
            <a href="{{ route('permissions.create') }}"
            class="bg-slate-700 text-sm text-white rounded-md px-3 py-2">Create</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @include('common.session')
            <table class="w-full">
                <thead class="bg-gray-50">
                    <tr class="border-b">
                        <th class="px-3 py-3 text-left" width="50">#</th>
                        <th class="px-3 py-3 text-left">Name</th>
                        <th class="px-3 py-3 text-left" width="180">Created</th>
                        <th class="px-3 py-3 text-center"width="200">Action</th>
                    </tr>
                </thead>


                <tbody class="bg-gray-50">
                    @foreach ($permissions as $permission)

                    <tr class="border-b">
                        <td class="px-3 py-3 text-left">{{$permission->id}}</td>
                        <td class="px-3 py-3 text-left">{{$permission->name}}</td>
                        <td class="px-3 py-3 text-left">{{ \Carbon\Carbon::parse($permission->created_at)->format('d M, Y') }}</td>
                        <td class="px-3 py-3 text-center">
                            <a href="{{route('permissions.edit',$permission->id)}}" class="bg-green-500 text-sm text-white rounded-md px-5 py-3">Edit</a>
                            @can('Delete Permission')

                            <a href="javascript:void(0);" onclick="deletPermission({{$permission->id}})" class="bg-red-500 text-sm text-white rounded-md px-5 py-3">Delete</a>
                            @endcan
                        </td>
                    </tbody>

                    @endforeach

                </table>
                {{$permissions->links()}}
            </div>
        </div>
           <x-slot name="script">
                <script type="text/javascript">
                    function deletPermission(id){
                        if(confirm("Are you sure you want to delete?")){
                            $.ajax({
                                url : '{{route("permissions.delete")}}',
                                type : 'delete',
                                data : {id:id},
                                dataType : 'json',
                                headers : {
                                    'x-csrf-token' :'{{ csrf_token()}}'
                                },
                                success : function(response){
                                    window.location.href = "{{route('permissions.index')}}"
                                }
                            })
                        }
                    }
                </script>
           </x-slot>

</x-app-layout>
