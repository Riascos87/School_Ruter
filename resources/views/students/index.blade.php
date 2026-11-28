<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold text-gray-800">Mis estudiantes</h2></x-slot>
    <div class="py-8"><div class="mx-auto max-w-5xl sm:px-6 lg:px-8">
        <div class="mb-4 text-right"><a href="{{ route('students.create') }}" class="rounded bg-indigo-600 px-4 py-2 text-sm font-semibold text-white">Registrar estudiante</a></div>
        @if(session('success')) <div class="mb-4 rounded bg-green-50 p-4 text-green-700">{{ session('success') }}</div> @endif
        <div class="overflow-hidden bg-white shadow sm:rounded-lg">
            @forelse($students as $student)
                <div class="border-b p-5"><p class="font-semibold">{{ $student->name }} {{ $student->last_name }}</p><p class="text-sm text-gray-600">Documento: {{ $student->document }} · {{ $student->email }} · {{ $student->assignments()->count() }} asignación(es)</p></div>
            @empty <p class="p-6 text-gray-600">Aún no tienes estudiantes registrados.</p>
            @endforelse
        </div>
    </div></div>
</x-app-layout>
