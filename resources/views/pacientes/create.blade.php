<x-app-layout>

    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="text-2xl font-bold text-blue-700">
                ➕ Registrar Nuevo Paciente
            </h2>

            <a href="{{ route('pacientes.index') }}"
               class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg text-sm">
                ← Volver
            </a>
        </div>
    </x-slot>

    <div class="p-6">

        <div class="max-w-3xl mx-auto bg-white shadow rounded-xl p-6">

            <!-- ALERTA -->
            <div class="mb-6 bg-blue-50 border-l-4 border-blue-500 p-4 rounded">
                <p class="text-blue-700 text-sm">
                    🧠 Complete los datos del paciente correctamente. Todos los campos son obligatorios.
                </p>
            </div>

            <!-- ERRORES -->
            @if ($errors->any())
                <div class="mb-6 bg-red-50 border-l-4 border-red-500 p-4 rounded">
                    <ul class="text-red-700 text-sm list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- FORMULARIO -->
            <form method="POST" action="{{ route('pacientes.store') }}" class="space-y-5">
                @csrf

                <!-- NOMBRE -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Nombre</label>
                    <input type="text"
                           name="nombre"
                           value="{{ old('nombre') }}"
                           class="w-full border rounded-lg p-2 focus:ring focus:ring-blue-200"
                           placeholder="Ej: Juan">
                </div>

                <!-- APELLIDO -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Apellido</label>
                    <input type="text"
                           name="apellido"
                           value="{{ old('apellido') }}"
                           class="w-full border rounded-lg p-2 focus:ring focus:ring-blue-200"
                           placeholder="Ej: Pérez">
                </div>

                <!-- FECHA NACIMIENTO -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Fecha de Nacimiento</label>
                    <input type="date"
                           name="fecha_nacimiento"
                           value="{{ old('fecha_nacimiento') }}"
                           class="w-full border rounded-lg p-2 focus:ring focus:ring-blue-200">
                </div>

                <!-- GENERO -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Género</label>
                    <select name="genero"
                            class="w-full border rounded-lg p-2 focus:ring focus:ring-blue-200">
                        <option value="">Seleccione</option>
                        <option value="masculino" {{ old('genero') == 'masculino' ? 'selected' : '' }}>Masculino</option>
                        <option value="femenino" {{ old('genero') == 'femenino' ? 'selected' : '' }}>Femenino</option>
                    </select>
                </div>

                <!-- TELEFONO -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Teléfono</label>
                    <input type="text"
                           name="telefono"
                           value="{{ old('telefono') }}"
                           class="w-full border rounded-lg p-2 focus:ring focus:ring-blue-200"
                           placeholder="Ej: 999 888 777">
                </div>

                <!-- DIRECCION -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Dirección</label>
                    <textarea name="direccion"
                              class="w-full border rounded-lg p-2 focus:ring focus:ring-blue-200"
                              placeholder="Dirección completa...">{{ old('direccion') }}</textarea>
                </div>

                <!-- BOTONES -->
                <div class="flex justify-end gap-3">

                    <a href="{{ route('pacientes.index') }}"
                       class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg">
                        Cancelar
                    </a>

                    <button type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg">
                        💾 Guardar Paciente
                    </button>

                </div>

            </form>

        </div>

    </div>

</x-app-layout>