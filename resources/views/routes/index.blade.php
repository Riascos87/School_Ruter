<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="text-xl font-semibold text-gray-800">Rutas escolares</h2>

            <a href="{{ route('routes.create') }}"
                class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white">
                Crear ruta
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
            @if (session('success'))
                <div class="mb-4 rounded border border-green-300 bg-green-50 p-4 text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                @if ($routes->isEmpty())
                    <p class="p-6 text-gray-600">
                        Aún no hay rutas creadas.
                    </p>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">ID</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">Ruta</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">Dirección</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">Conductor</th>
                                    <th class="px-4 py-3 text-left text-xs font-medium uppercase text-gray-500">Monitor</th>
                                    <th class="px-4 py-3 text-right text-xs font-medium uppercase text-gray-500">Acciones</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-200 bg-white">
                                @foreach ($routes as $schoolRoute)
                                    <tr>
                                        <td class="px-4 py-3 text-sm text-gray-700">
                                            {{ $schoolRoute->id }}
                                        </td>
                                        <td class="px-4 py-3 text-sm text-gray-700">
                                            <p class="font-semibold">{{ $schoolRoute->name }}</p>
                                            <p class="text-xs text-gray-500">{{ $schoolRoute->institution }}</p>
                                        </td>
                                        <td class="px-4 py-3 text-sm text-gray-700">
                                            {{ $schoolRoute->direction === 'outbound'
                                                ? 'Ida a la institución'
                                                : 'Regreso a casa' }}
                                        </td>
                                        <td class="px-4 py-3 text-sm text-gray-700">
                                            {{ $schoolRoute->driver?->name }}
                                            {{ $schoolRoute->driver?->last_name }}
                                        </td>
                                        <td class="px-4 py-3 text-sm text-gray-700">
                                            {{ $schoolRoute->monitor
                                                ? $schoolRoute->monitor->name . ' ' . $schoolRoute->monitor->last_name
                                                : 'Sin asignar' }}
                                        </td>
                                        <td class="px-4 py-3 text-right text-sm">
                                            <a class="text-indigo-600 hover:underline"
                                                href="{{ route('routes.show', $schoolRoute) }}">
                                                Ver
                                            </a>

                                            <a class="ms-3 text-amber-600 hover:underline"
                                                href="{{ route('routes.edit', $schoolRoute) }}">
                                                Editar
                                            </a>

                                            <form class="ms-3 inline"
                                                method="POST"
                                                action="{{ route('routes.destroy', $schoolRoute) }}"
                                                onsubmit="return confirm('¿Eliminar esta ruta? Esta acción no se puede deshacer.');">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                    class="text-red-600 hover:underline">
                                                    Eliminar
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="p-4">
                        {{ $routes->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>