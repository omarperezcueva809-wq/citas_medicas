<x-app-layout>

    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="text-2xl font-bold text-blue-700">
                🧑‍⚕️ Gestión de Pacientes
            </h2>

            <a href="{{ route('pacientes.create') }}"
               class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm">
                ➕ Nuevo Paciente
            </a>
        </div>
    </x-slot>

    <div class="p-6 space-y-6">

        <!-- 🔍 BUSCADOR -->
        <div class="bg-white p-4 rounded-xl shadow flex gap-3 items-center">

            <form method="GET" class="w-full flex gap-3">
                <input type="text"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Buscar por nombre o DNI..."
                       class="w-full border rounded-lg px-3 py-2 focus:ring focus:ring-blue-200">

                <button class="bg-blue-600 text-white px-4 py-2 rounded-lg">
                    Buscar
                </button>
            </form>

        </div>

        <!-- 📋 TABLA -->
        <div class="bg-white rounded-xl shadow overflow-hidden">

            <table class="w-full text-sm">

                <thead class="bg-gray-100 text-gray-700">
                    <tr>
                        <th class="p-3 text-left">ID</th>
                        <th class="p-3 text-left">Nombre</th>
                        <th class="p-3 text-left">DNI</th>
                        <th class="p-3 text-left">Teléfono</th>
                        <th class="p-3 text-left">Estado</th>
                        <th class="p-3 text-left">Registro</th>
                        <th class="p-3 text-center">Acciones</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($pacientes as $paciente)
                        <tr class="border-b hover:bg-gray-50">

                            <td class="p-3">{{ $paciente->id }}</td>

                            <td class="p-3 font-semibold text-gray-700">
                                {{ $paciente->nombre }}
                            </td>

                            <td class="p-3">
                                {{ $paciente->dni }}
                            </td>

                            <td class="p-3">
                                {{ $paciente->telefono ?? '—' }}
                            </td>

                            <td class="p-3">
                                <span class="px-2 py-1 text-xs rounded-full
                                    {{ $paciente->estado == 'activo' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                    {{ ucfirst($paciente->estado ?? 'activo') }}
                                </span>
                            </td>

                            <td class="p-3 text-gray-500">
                                {{ $paciente->created_at->format('d/m/Y') }}
                            </td>

                            <!-- ACCIONES -->
                            <td class="p-3">

                                <div class="flex justify-center gap-2">

                                    <!-- Ver -->
                                    <a href="{{ route('pacientes.show', $paciente) }}"
                                       class="bg-gray-500 hover:bg-gray-600 text-white px-3 py-1 rounded text-xs">
                                        Ver
                                    </a>

                                    <!-- Editar -->
                                    <a href="{{ route('pacientes.edit', $paciente) }}"
                                       class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-xs">
                                        Editar
                                    </a>

                                    <!-- Eliminar -->
                                    <form method="POST"
                                          action="{{ route('pacientes.destroy', $paciente) }}"
                                          onsubmit="return confirm('¿Eliminar este paciente?')">
                                        @csrf
                                        @method('DELETE')

                                        <button class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-xs">
                                            Eliminar
                                        </button>
                                    </form>

                                </div>

                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-6 text-center text-gray-500">
                                No hay pacientes registrados
                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>

        </div>

        <!-- 📊 FOOTER INFO -->
        <div class="text-sm text-gray-500">
            Total de pacientes: <strong>{{ $pacientes->count() }}</strong>
        </div>

    </div>

</x-app-layout>