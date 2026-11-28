<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold text-gray-800">Asignaciones de estudiantes</h2></x-slot>
    <div class="py-8"><div class="mx-auto max-w-6xl sm:px-6 lg:px-8">
        @if(session('success')) <div class="mb-4 rounded bg-green-50 p-4 text-green-700">{{ session('success') }}</div> @endif
        @if($errors->any()) <div class="mb-4 rounded bg-red-50 p-4 text-red-700">{{ $errors->first() }}</div> @endif
        <div class="mb-6 bg-white p-6 shadow sm:rounded-lg"><form method="POST" action="{{ route('assignments.store') }}" class="flex flex-wrap items-end gap-4">@csrf
            <label class="block text-sm">Estudiante<select name="student_id" class="mt-1 block rounded border-gray-300" required><option value="">Selecciona</option>@foreach($students as $student)<option value="{{ $student->id }}">{{ $student->name }} {{ $student->last_name }} ({{ $student->document }})</option>@endforeach</select></label>
            <label class="block text-sm">Ruta<select name="school_route_id" class="mt-1 block rounded border-gray-300" required><option value="">Selecciona</option>@foreach($routes as $schoolRoute)<option value="{{ $schoolRoute->id }}">{{ $schoolRoute->name }} - {{ $schoolRoute->direction === 'outbound' ? 'Ida' : 'Regreso' }}</option>@endforeach</select></label>
            <x-primary-button>Asignar</x-primary-button>
        </form></div>
        <div class="overflow-hidden bg-white shadow sm:rounded-lg"><table class="min-w-full"><thead class="bg-gray-50"><tr><th class="p-3 text-left">Estudiante</th><th class="p-3 text-left">Acudiente</th><th class="p-3 text-left">Ruta</th><th class="p-3"></th></tr></thead><tbody>@forelse($assignments as $assignment)<tr class="border-t"><td class="p-3">{{ $assignment->student->name }} {{ $assignment->student->last_name }}</td><td class="p-3">{{ $assignment->student->guardian?->name }} {{ $assignment->student->guardian?->last_name }}</td><td class="p-3">{{ $assignment->schoolRoute->name }}</td><td class="p-3 text-right"><form method="POST" action="{{ route('assignments.destroy', $assignment) }}">@csrf @method('DELETE')<button class="text-red-600" onclick="return confirm('¿Eliminar asignación?')">Eliminar</button></form></td></tr>@empty<tr><td colspan="4" class="p-5 text-gray-600">No hay asignaciones.</td></tr>@endforelse</tbody></table></div>
        <div class="mt-4">{{ $assignments->links() }}</div>
    </div></div>
</x-app-layout>
