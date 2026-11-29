<x-guest-layout>
    <h1>Crea tu cuenta</h1>
    <p class="mb-6 text-sm text-gray-600">Completa tus datos para unirte a la comunidad escolar.</p>
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
            <div>
                <x-input-label for="name" value="Nombres" />
                <x-text-input id="name" class="block mt-1 w-full"
                    type="text" name="name" :value="old('name')"
                    required autofocus maxlength="60" autocomplete="given-name" />
                <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="last_name" value="Apellidos" />
                <x-text-input id="last_name" class="block mt-1 w-full"
                    type="text" name="last_name" :value="old('last_name')"
                    required maxlength="60" autocomplete="family-name" />
                <x-input-error :messages="$errors->get('last_name')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="document_type" value="Tipo de documento" />
                <select id="document_type" name="document_type" required
                    class="block mt-1 w-full rounded-md border-gray-300">
                    <option value="">Selecciona una opción</option>
                    <option value="cc" @selected(old('document_type') === 'cc')>Cédula de ciudadanía</option>
                    <option value="ce" @selected(old('document_type') === 'ce')>Cédula de extranjería</option>
                    <option value="pasaporte" @selected(old('document_type') === 'pasaporte')>Pasaporte</option>
                    <option value="rc" @selected(old('document_type') === 'rc')>Otro</option>
                </select>
                <x-input-error :messages="$errors->get('document_type')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="document" value="Documento" />
                <x-text-input id="document" class="block mt-1 w-full"
                    type="text" name="document" :value="old('document')"
                    required inputmode="numeric" pattern="[0-9]{6,10}"
                    minlength="6" maxlength="10" />
                <x-input-error :messages="$errors->get('document')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="role" value="Rol" />
                <select id="role" name="role" required
                    class="block mt-1 w-full rounded-md border-gray-300">
                    <option value="">Selecciona una opción</option>
                    <option value="guardian" @selected(old('role') === 'guardian')>Acudiente</option>
                    <option value="driver" @selected(old('role') === 'driver')>Conductor</option>
                    <option value="monitor" @selected(old('role') === 'monitor')>Monitor</option>
                    <option value="administrator" @selected(old('role') === 'administrator')>Administrador</option>
                </select>
                <x-input-error :messages="$errors->get('role')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="age" value="Edad" />
                <x-text-input id="age" class="block mt-1 w-full"
                    type="number" name="age" :value="old('age')"
                    required min="18" max="75" />
                <x-input-error :messages="$errors->get('age')" class="mt-2" />
            </div>

            <div class="md:col-span-2">
                <x-input-label for="address" value="Dirección" />
                <x-text-input id="address" class="block mt-1 w-full"
                    type="text" name="address" :value="old('address')"
                    required maxlength="250" autocomplete="street-address" />
                <x-input-error :messages="$errors->get('address')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="phone" value="Teléfono" />
                <x-text-input id="phone" class="block mt-1 w-full"
                    type="tel" name="phone" :value="old('phone')"
                    required inputmode="numeric" pattern="[0-9]{10}" maxlength="10" />
                <x-input-error :messages="$errors->get('phone')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="email" value="Correo electrónico" />
                <x-text-input id="email" class="block mt-1 w-full"
                    type="email" name="email" :value="old('email')"
                    required autocomplete="email" />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="password" value="Contraseña" />
                <x-text-input id="password" class="block mt-1 w-full"
                    type="password" name="password" required minlength="8"
                    autocomplete="new-password" />
                <p class="mt-1 text-xs text-gray-500">
                    Mínimo 8 caracteres; usa mayúscula, minúscula, número y símbolo.
                </p>
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="password_confirmation" value="Confirmar contraseña" />
                <x-text-input id="password_confirmation" class="block mt-1 w-full"
                    type="password" name="password_confirmation" required
                    autocomplete="new-password" />
            </div>
        </div>

        <div class="flex items-center justify-end mt-6">
            <a class="underline text-sm text-gray-600 hover:text-gray-900"
                href="{{ route('login') }}">
                ¿Ya tienes cuenta?
            </a>

            <x-primary-button class="ms-4">
                Registrarme
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
