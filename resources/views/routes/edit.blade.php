<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold text-gray-800">Editar ruta</h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-4xl sm:px-6 lg:px-8">
            <div class="overflow-hidden bg-white p-6 shadow-sm sm:rounded-lg">
                <form method="POST"
                    action="{{ route('routes.update', $schoolRoute) }}">
                    @include('routes._form', [
                        'submitLabel' => 'Actualizar ruta',
                    ])
                </form>
            </div>
        </div>
    </div>
</x-app-layout>