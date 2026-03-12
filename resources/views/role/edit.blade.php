<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Role / Edit') }}
            </h2>
            <a href="{{ route('roles.index') }}" class="bg-slate-700 text-sm text-white rounded-md px-3 py-2">Back</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('roles.update', $role->id) }}" method="POST">
                        @csrf
                        <div>
                            <label for="name" class="text-lg font-medium">Name</label>
                            <div class="my-3">
                                <input value="{{ $role->name }}" type="text" name="name"
                                    class="border-gray-700 w-1/2 rounded-lg" placeholder="Enter Name">
                                @error('name')
                                    <p class="text-red-700 font-medium">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="grid grid-cols-4 mb-4">
                                @foreach ($permissions as $permission)
                                    <div>
                                        <input {{($haspermission->contains($permission->name)) ? 'checked' : ''}} type="checkbox" class="rounded" id="permission-{{ $permission->id }}" name="permission[]" value="{{$permission->name}}">
                                        <label for="permission-{{ $permission->id }}">{{$permission->name}}</label>
                                    </div>
                                @endforeach
                            </div>
                            <button class="bg-slate-700 text-sm text-white rounded-md px-5 py-3 hover:bg-green-500">Update</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
