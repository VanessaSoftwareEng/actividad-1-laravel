<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Módulos de Gestión</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <a href="{{ route('users.index') }}" class="block p-6 bg-blue-500 text-white rounded-lg shadow hover:bg-blue-600 text-center">
                        <span class="text-2xl font-bold">Usuarios</span>
                        <p class="mt-2">Gestionar usuarios del sistema</p>
                    </a>
                    <a href="{{ route('products.index') }}" class="block p-6 bg-green-500 text-white rounded-lg shadow hover:bg-green-600 text-center">
                        <span class="text-2xl font-bold">Productos</span>
                        <p class="mt-2">Gestionar catálogo de productos</p>
                    </a>
                    <a href="{{ route('audits.index') }}" class="block p-6 bg-purple-500 text-white rounded-lg shadow hover:bg-purple-600 text-center">
                        <span class="text-2xl font-bold">Auditoría</span>
                        <p class="mt-2">Ver historial de cambios</p>
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
