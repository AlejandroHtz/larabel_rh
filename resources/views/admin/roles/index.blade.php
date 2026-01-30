<x-app-layout>
    <h1 class="text-xl font-bold mb-4">Roles</h1>

    @foreach($roles as $role)
        <div class="border p-4 mb-4">
            <h2>{{ $role->name }}</h2>

            <form method="POST" action="{{ route('admin.roles.update', $role) }}">
                @csrf
                @method('PUT')

                @foreach($permissions as $permission)
                    <label>
                        <input type="checkbox"
                               name="permissions[]"
                               value="{{ $permission->id }}"
                               @checked($role->permissions->contains($permission))>
                        {{ $permission->name }}
                    </label><br>
                @endforeach

                <button>Guardar</button>
            </form>
        </div>
    @endforeach
</x-app-layout>
