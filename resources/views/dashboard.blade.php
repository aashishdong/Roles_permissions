<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">

            <h1 class="text-xl font-semibold">
                Dashboard
            </h1>

            <div class="flex space-x-3">
                <a href="{{ route('permissions.index') }}" class="px-4 py-2 bg-purple-500 text-white rounded-md">
                    Permissions
                </a>

                <a href="{{ route('roles.index') }}" class="px-4 py-2 bg-purple-500 text-white rounded-md">
                    Roles
                </a>
            </div>

        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __("You're logged in!") }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
