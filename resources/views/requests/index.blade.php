<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold text-gray-800">Solicitudes de transporte</h2></x-slot>
    <div class="py-8"><div class="mx-auto max-w-6xl sm:px-6 lg:px-8">
        @if(session('success')) <div class="mb-4 rounded bg-green-50 p-4 text-green-700">{{ session('success') }}</div> @endif
        @if($errors->any()) <div class="mb-4 rounded bg-red-50 p-4 text-red-700">{{ $errors->first() }}</div> @endif
        @if(auth()->user()->role !== 'administrator')
            <div class="mb-6 bg-white p-6 shadow sm:rounded-lg"><form method="POST" action="{{ route('requests.store') }}" class="flex flex-wrap items-end gap-4">@csrf
                <label>Tipo<select name="type" class="mt-1 block rounded border-gray-300" required><option value="">Selecciona</option>@foreach($availableTypes as $type)<option value="{{ $type }}">{{ str_replace('_', ' ', $type) }}</option>@endforeach</select></label>
                <label>Dirección<select name="direction" class="mt-1 block rounded border-gray-300"><option value="">No aplica</option><option value="outbound">Ida</option><option value="return">Regreso</option></select></label>
                <label class="grow">Detalle<textarea name="note" rows="2" maxlength="1000" class="mt-1 block w-full rounded border-gray-300"></textarea></label><x-primary-button>Enviar</x-primary-button>
            </form></div>
        @endif
        <div class="overflow-hidden bg-white shadow sm:rounded-lg"><table class="min-w-full"><thead class="bg-gray-50"><tr><th class="p-3 text-left">Solicitante</th><th class="p-3 text-left">Tipo</th><th class="p-3 text-left">Detalle</th><th class="p-3 text-left">Estado</th><th class="p-3"></th></tr></thead><tbody>@forelse($requests as $transportRequest)<tr class="border-t"><td class="p-3">{{ $transportRequest->requester->name }} {{ $transportRequest->requester->last_name }}</td><td class="p-3">{{ str_replace('_', ' ', $transportRequest->type) }}</td><td class="p-3">{{ $transportRequest->details['note'] ?? 'Sin detalle' }}</td><td class="p-3">{{ $transportRequest->status }}</td><td class="p-3">@if(auth()->user()->role === 'administrator' && $transportRequest->status === 'pending')<form method="POST" action="{{ route('requests.review', $transportRequest) }}" class="flex gap-2">@csrf @method('PATCH')<input name="review_note" placeholder="Nota" class="w-24 rounded border-gray-300"><button name="status" value="approved" class="text-green-600">Aprobar</button><button name="status" value="rejected" class="text-red-600">Rechazar</button></form>@endif</td></tr>@empty<tr><td colspan="5" class="p-5 text-gray-600">No hay solicitudes.</td></tr>@endforelse</tbody></table></div><div class="mt-4">{{ $requests->links() }}</div>
    </div></div>
</x-app-layout>
