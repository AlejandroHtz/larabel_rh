@auth
<nav class="bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 flex justify-between h-16">

        <div class="flex space-x-6 items-center">
            <a href="{{ route('dashboard') }}">Dashboard</a>

            @if(auth()->user()->hasPermission('approve-users'))
                <a href="{{ route('admin.users.index') }}">Usuarios</a>
            @endif

            @if(auth()->user()->hasPermission('manage-roles'))
                <a href="{{ route('admin.roles.index') }}">Roles</a>
            @endif
        </div>

            

        <div class="flex items-center space-x-4">
            @if(auth()->user()->hasPermission('edit-profile'))
                <a href="{{ route('profile.edit') }}">Perfil</a>
            @endif

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button>Cerrar sesión</button>
            </form>
        </div>
    </div>
</nav>
@endauth
