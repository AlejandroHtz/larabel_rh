<x-app-layout>
    <x-slot name="header">
        Permisos del rol: {{ ucfirst($role->name) }}
    </x-slot>

    <form method="POST"
          action="{{ route('admin.roles.update', $role) }}"
          class="max-w-4xl mx-auto bg-white p-6 rounded shadow">

        @csrf
        @method('PUT')

        @foreach($permissions as $module => $items)
            <div class="mb-6 border-b pb-4">
                <h3 class="font-bold text-lg mb-3 text-gray-700">
                    {{ $module }}
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    @foreach($items as $permission)
                        <label class="flex items-center gap-2">
                            <input type="checkbox"
                                name="permissions[]"
                                value="{{ $permission->id }}"
                                @checked($role->permissions->contains($permission))
                                @disabled(
                                    $permission->is_protected && $role->name === 'admin'
                                )
                            >
                            <span>{{ $permission->name }}</span>
                            @if($permission->is_protected)
                                <span class="text-xs text-red-500 ml-2">(Protegido)</span>
                            @endif
                        </label>
                    @endforeach
                </div>
            </div>
        @endforeach

        
        <button class="mt-4 bg-green-600 text-white px-4 py-2 rounded">
            Guardar permisos
        </button> 
    </form>
</x-app-layout>
