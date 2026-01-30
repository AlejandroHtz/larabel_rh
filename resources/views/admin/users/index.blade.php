<x-app-layout>
    <h1 class="text-xl font-bold mb-4">Usuarios pendientes</h1>

    @foreach($users as $user)
        <div class="border p-4 mb-2">
            <p>{{ $user->name }} ({{ $user->email }})</p>
            @if ($errors->any())
                <div class="bg-red-100 text-red-700 p-2 mb-4">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <a href="{{ route('admin.users.approve.form', $user) }}"
            class="text-green-600 underline">
                Aprobar
            </a>
        </div>
    @endforeach
</x-app-layout>
