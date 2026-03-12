<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('User / Edit') }}
            </h2>
            <a href="{{ route('users.index') }}" class="bg-slate-700 text-sm text-white rounded-md px-3 py-2">Back</a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form action="{{ route('users.update', $user->id) }}" method="POST">
                        @csrf
                        <div>
                            <label for="name" class="text-lg font-medium">Name</label>
                            <div class="my-3">
                                <input value="{{ $user->name }}" type="text" name="name"
                                    class="border-gray-700 w-1/2 rounded-lg" placeholder="Enter Name">
                                @error('name')
                                    <p class="text-red-700 font-medium">{{ $message }}</p>
                                @enderror
                            </div>
                             <label for="name" class="text-lg font-medium">Email</label>
                            <div class="my-3">
                                <input value="{{ $user->email }}" type="text" name="email"
                                    class="border-gray-700 w-1/2 rounded-lg" placeholder="Enter Email">
                                @error('email')
                                    <p class="text-red-700 font-medium">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="grid grid-cols-4 mb-4">
                                @foreach ($roles as $role)
                                    <div>
                                        <input {{($hasrole->contains($role->id)) ? 'checked' : ''}} type="checkbox" class="rounded" id="role-{{ $role->id }}" name="role[]" value="{{$role->name}}">
                                        <label for="role-{{ $role->id }}">{{$role->name}}</label>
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
