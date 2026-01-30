<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Cuenta pendiente') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-xl mx-auto text-center">
            <h1 class="text-2xl font-bold">
                Cuenta pendiente de aprobación
            </h1>

            <p class="mt-4 text-gray-600">
                Tu cuenta fue creada correctamente y está en proceso de validación.
                Recibirás un correo cuando sea aprobada.
            </p>

            <form method="POST" action="{{ route('logout') }}" class="mt-6">
                @csrf
                <x-danger-button>
                    Cerrar sesión
                </x-danger-button>
            </form>
        </div>
    </div>
</x-app-layout>
