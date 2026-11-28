<x-app-layout>
    <x-slot name="header"><h2 class="text-xl font-semibold text-gray-800">Registrar estudiante</h2></x-slot>
    <div class="py-8"><div class="mx-auto max-w-3xl sm:px-6 lg:px-8"><div class="bg-white p-6 shadow sm:rounded-lg">
        <form method="POST" action="{{ route('students.store') }}" class="grid grid-cols-1 gap-4 md:grid-cols-2">@csrf
            @foreach(['name'=>'Nombres','last_name'=>'Apellidos','document'=>'Documento','address'=>'Dirección','phone'=>'Teléfono','email'=>'Correo propio'] as $field => $label)
                <div class="{{ $field === 'address' ? 'md:col-span-2' : '' }}"><x-input-label :for="$field" :value="$label" /><x-text-input :id="$field" class="mt-1 block w-full" :type="$field === 'email' ? 'email' : 'text'" :name="$field" :value="old($field)" required /><x-input-error :messages="$errors->get($field)" class="mt-1" /></div>
            @endforeach
            <div><x-input-label for="document_type" value="Tipo de documento" /><select id="document_type" name="document_type" class="mt-1 block w-full rounded border-gray-300" required><option value="ti">Tarjeta de identidad</option><option value="rc">Registro civil</option><option value="cc">Cédula</option><option value="ce">Cédula de extranjería</option><option value="pasaporte">Pasaporte</option></select></div>
            <div><x-input-label for="age" value="Edad" /><x-text-input id="age" class="mt-1 block w-full" type="number" name="age" min="5" max="75" required /></div>
            <div><x-input-label for="password" value="Contraseña" /><x-text-input id="password" class="mt-1 block w-full" type="password" name="password" required /><x-input-error :messages="$errors->get('password')" class="mt-1" /></div>
            <div><x-input-label for="password_confirmation" value="Confirmar contraseña" /><x-text-input id="password_confirmation" class="mt-1 block w-full" type="password" name="password_confirmation" required /></div>
            <div class="md:col-span-2"><x-primary-button>Crear cuenta del estudiante</x-primary-button> <a class="ms-3 text-sm text-gray-600" href="{{ route('students.index') }}">Cancelar</a></div>
        </form>
    </div></div></div>
</x-app-layout>
