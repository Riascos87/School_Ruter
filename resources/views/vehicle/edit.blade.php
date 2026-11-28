<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold text-gray-800">Mi vehículo</h2></x-slot>
    <div class="py-8"><div class="mx-auto max-w-3xl sm:px-6 lg:px-8"><div class="bg-white p-6 shadow sm:rounded-lg">
        @if(session('success')) <div class="mb-4 rounded bg-green-50 p-4 text-green-700">{{ session('success') }}</div> @endif
        @if($errors->any()) <div class="mb-4 rounded bg-red-50 p-4 text-red-700">{{ $errors->first() }}</div> @endif
        <form method="POST" action="{{ route('vehicle.update') }}" class="grid grid-cols-1 gap-4 md:grid-cols-2">@csrf @method('PUT')
            @foreach(['plate'=>'Placa','model'=>'Modelo','color'=>'Color','engine_number'=>'Número de motor','chassis_number'=>'Número de chasis'] as $field => $label)
                <label>{{ $label }}<input name="{{ $field }}" value="{{ old($field, $vehicle->$field) }}" maxlength="{{ $field === 'plate' ? 12 : 60 }}" class="mt-1 block w-full rounded border-gray-300" required></label>
            @endforeach
            <label class="md:col-span-2">Descripción<textarea name="description" rows="3" maxlength="300" class="mt-1 block w-full rounded border-gray-300">{{ old('description', $vehicle->description) }}</textarea></label>
            <x-primary-button>Guardar vehículo</x-primary-button>
        </form>
    </div></div></div>
</x-app-layout>
