<x-app-layout>
    <x-slot name="header">
        Roles del sistema
    </x-slot>

    <div class="max-w-4xl mx-auto space-y-4">
        @foreach($roles as $role)
            <div class="flex justify-between items-center p-4 bg-white rounded shadow">
                <span class="font-semibold">{{ ucfirst($role->name) }}</span>

                <a href="{{ route('admin.roles.edit', $role) }}"
                   class="text-blue-600 hover:underline">
                    Editar permisos
                </a>
            </div>
        @endforeach
    </div>
</x-app-layout>

