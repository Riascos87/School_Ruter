<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold text-gray-800">Novedades de rutas</h2></x-slot>
    <div class="py-8"><div class="mx-auto max-w-6xl sm:px-6 lg:px-8">
        @if(session('success')) <div class="mb-4 rounded bg-green-50 p-4 text-green-700">{{ session('success') }}</div> @endif
        @if($errors->any()) <div class="mb-4 rounded bg-red-50 p-4 text-red-700">{{ $errors->first() }}</div> @endif
        @if(auth()->user()->role === 'monitor')
            <div class="mb-6 bg-white p-6 shadow sm:rounded-lg"><form method="POST" action="{{ route('developments.store') }}" class="flex flex-wrap items-end gap-4">@csrf
                <label>Ruta<select name="school_route_id" class="mt-1 block rounded border-gray-300" required><option value="">Selecciona</option>@foreach($routes as $route)<option value="{{ $route->id }}">{{ $route->name }}</option>@endforeach</select></label>
                <label class="grow">Novedad<textarea name="message" rows="2" maxlength="2000" class="mt-1 block w-full rounded border-gray-300" required></textarea></label><x-primary-button>Enviar</x-primary-button>
            </form></div>
        @endif
        <div class="overflow-hidden bg-white shadow sm:rounded-lg"><table class="min-w-full"><thead class="bg-gray-50"><tr><th class="p-3 text-left">Fecha</th><th class="p-3 text-left">Ruta</th><th class="p-3 text-left">Reportó</th><th class="p-3 text-left">Mensaje</th></tr></thead><tbody>@forelse($developments as $development)<tr class="border-t"><td class="p-3">{{ $development->created_at->format('d/m/Y H:i') }}</td><td class="p-3">{{ $development->schoolRoute->name }}</td><td class="p-3">{{ $development->reporter?->name }}</td><td class="p-3">{{ $development->message }}</td></tr>@empty<tr><td colspan="4" class="p-5 text-gray-600">No hay novedades.</td></tr>@endforelse</tbody></table></div><div class="mt-4">{{ $developments->links() }}</div>
    </div></div>
</x-app-layout>
