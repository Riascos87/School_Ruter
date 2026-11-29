<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold text-gray-800">Asistencia</h2></x-slot>
    <div class="py-8"><div class="mx-auto max-w-6xl sm:px-6 lg:px-8">
        @if(session('success')) <div class="mb-4 rounded bg-green-50 p-4 text-green-700">{{ session('success') }}</div> @endif
        @if($errors->any()) <div class="mb-4 rounded bg-red-50 p-4 text-red-700">{{ $errors->first() }}</div> @endif
        <div class="mb-6 bg-white p-6 shadow sm:rounded-lg"><form method="POST" action="{{ route('attendance.store') }}" class="flex flex-wrap items-end gap-4">@csrf
            <label class="text-sm">Ruta<select id="attendance_route" name="school_route_id" class="mt-1 block rounded border-gray-300" required><option value="">Selecciona</option>@foreach($routes as $route)<option value="{{ $route->id }}">{{ $route->name }}</option>@endforeach</select></label>
            <label class="text-sm">Estudiante<select id="attendance_student" name="student_id" class="mt-1 block rounded border-gray-300" required><option value="">Selecciona</option>@foreach($students as $student)<option value="{{ $student->id }}" data-routes="{{ $student->assignments->pluck('school_route_id')->join(',') }}">{{ $student->name }} {{ $student->last_name }}</option>@endforeach</select></label>
            <label class="text-sm">Fecha<input class="mt-1 block rounded border-gray-300" type="date" name="attendance_date" value="{{ now()->toDateString() }}" required></label>
            <label class="text-sm">Estado<select name="status" class="mt-1 block rounded border-gray-300"><option value="present">Presente</option><option value="absent">Ausente</option><option value="justified">Justificada</option></select></label>
            <label class="text-sm">Nota<input class="mt-1 block rounded border-gray-300" name="notes" maxlength="1000"></label><x-primary-button>Guardar</x-primary-button>
        </form></div>
        <script>document.addEventListener('DOMContentLoaded',()=>{const route=document.querySelector('#attendance_route'),student=document.querySelector('#attendance_student');const sync=()=>{[...student.options].forEach(o=>{if(!o.value)return; o.hidden=route.value&&!o.dataset.routes.split(',').includes(route.value);});if(student.selectedOptions[0]?.hidden)student.value='';};route.addEventListener('change',sync);sync();});</script>
        <div class="overflow-hidden bg-white shadow sm:rounded-lg"><table class="min-w-full"><thead class="bg-gray-50"><tr><th class="p-3 text-left">Fecha</th><th class="p-3 text-left">Estudiante</th><th class="p-3 text-left">Ruta</th><th class="p-3 text-left">Estado</th></tr></thead><tbody>@forelse($attendances as $attendance)<tr class="border-t"><td class="p-3">{{ $attendance->attendance_date->format('d/m/Y') }}</td><td class="p-3">{{ $attendance->student->name }} {{ $attendance->student->last_name }}</td><td class="p-3">{{ $attendance->schoolRoute->name }}</td><td class="p-3">{{ $attendance->status }}</td></tr>@empty<tr><td colspan="4" class="p-5 text-gray-600">No hay asistencias registradas.</td></tr>@endforelse</tbody></table></div>
    </div></div>
</x-app-layout>
