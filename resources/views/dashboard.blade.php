<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="text-3xl font-bold text-blue-700">
                🏥 Sistema de Citas Médicas
            </h2>

            <div class="text-sm bg-green-100 text-green-700 px-4 py-2 rounded-full">
                {{ Auth::user()->name }}
            </div>
        </div>
    </x-slot>

    <div class="p-6">

        <!-- Estadísticas -->
        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-6 gap-5">

            <div class="bg-blue-500 text-white rounded-xl p-5 shadow">
                <h3>Pacientes</h3>
                <p class="text-3xl font-bold">{{ $pacientes }}</p>
            </div>

            <div class="bg-green-500 text-white rounded-xl p-5 shadow">
                <h3>Médicos</h3>
                <p class="text-3xl font-bold">{{ $medicos }}</p>
            </div>

            <div class="bg-purple-500 text-white rounded-xl p-5 shadow">
                <h3>Citas</h3>
                <p class="text-3xl font-bold">{{ $citas }}</p>
            </div>

            <div class="bg-orange-500 text-white rounded-xl p-5 shadow">
                <h3>Hoy</h3>
                <p class="text-3xl font-bold">{{ $citasHoy ?? 0 }}</p>
            </div>

            <div class="bg-red-500 text-white rounded-xl p-5 shadow">
                <h3>Diagnósticos</h3>
                <p class="text-3xl font-bold">{{ $diagnosticos }}</p>
            </div>

            <div class="bg-indigo-500 text-white rounded-xl p-5 shadow">
                <h3>Tratamientos</h3>
                <p class="text-3xl font-bold">{{ $tratamientos }}</p>
            </div>

        </div>

        <!-- Acciones rápidas -->
        <div class="bg-white rounded-xl shadow mt-8 p-6">

            <h3 class="text-xl font-bold mb-4">
                Acciones Rápidas
            </h3>

            <div class="grid md:grid-cols-3 gap-4">

                <a href="{{ route('pacientes.create') }}"
                   class="bg-blue-500 text-white p-4 rounded-lg text-center">
                    ➕ Nuevo Paciente
                </a>

                <a href="#"
                   class="bg-green-500 text-white p-4 rounded-lg text-center">
                    🩺 Nuevo Médico
                </a>

                <a href="#"
                   class="bg-purple-500 text-white p-4 rounded-lg text-center">
                    📅 Agendar Cita
                </a>

            </div>
        </div>

        <!-- Próximas citas -->
        <div class="bg-white rounded-xl shadow mt-8 p-6">

            <h3 class="text-xl font-bold mb-4">
                Próximas Citas
            </h3>

            <table class="w-full">
                <thead>
                    <tr class="border-b">
                        <th class="text-left p-2">Paciente</th>
                        <th class="text-left p-2">Médico</th>
                        <th class="text-left p-2">Fecha</th>
                        <th class="text-left p-2">Estado</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td class="p-2">Sin registros</td>
                        <td>-</td>
                        <td>-</td>
                        <td>-</td>
                    </tr>
                </tbody>
            </table>

        </div>

    </div>
</x-app-layout>