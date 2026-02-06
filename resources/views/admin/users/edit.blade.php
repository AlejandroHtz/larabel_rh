<x-app-layout>
    <x-slot name="header">
        Editar usuario: {{ $user->name }}
    </x-slot>

    <form method="POST"
          action="{{ route('admin.users.update', $user) }}"
          class="max-w-xl mx-auto bg-white p-6 rounded shadow">

        @csrf
        @method('PUT')

        <h3 class="font-bold mb-4">Roles</h3>

        @foreach($roles as $role)
            <label class="flex items-center gap-2 mb-2">
                <input type="checkbox"
                       name="roles[]"
                       value="{{ $role->id }}"
                       @checked($user->roles->contains($role))
                >
                {{ ucfirst($role->name) }}
            </label>
        @endforeach

        <button class="mt-4 bg-green-600 text-white px-4 py-2 rounded">
            Guardar
        </button>
    </form>
</x-app-layout>
