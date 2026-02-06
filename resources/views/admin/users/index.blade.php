<x-app-layout>
    <x-slot name="header">
        Usuarios
    </x-slot>

    <table class="w-full bg-white rounded shadow">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Email</th>
                <th>Roles</th>
                <th></th>
            </tr>
        </thead>

        <tbody>
            @foreach($users as $user)
                <tr class="border-t">
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>
                        {{ $user->roles->pluck('name')->join(', ') ?: '—' }}
                    </td>
                    <td>
                        <a href="{{ route('admin.users.edit', $user) }}"
                           class="text-blue-600">
                           Editar
                        </a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    {{ $users->links() }}
</x-app-layout>
