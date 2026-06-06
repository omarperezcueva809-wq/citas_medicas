<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Sistema Médico') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 font-sans">

<div class="flex min-h-screen">

    <!-- SIDEBAR -->
    <aside class="w-64 bg-blue-900 text-white hidden md:flex flex-col">

        <!-- Logo -->
        <div class="p-5 text-2xl font-bold border-b border-blue-700">
            🏥 Clínica
        </div>

        <!-- Menu -->
        <nav class="flex-1 p-4 space-y-2">

            <a href="{{ route('dashboard') }}"
               class="flex items-center gap-3 p-3 rounded hover:bg-blue-700">
                <i class="fa-solid fa-gauge"></i> Dashboard
            </a>

            <a href="{{ route('pacientes.index') }}"
               class="flex items-center gap-3 p-3 rounded hover:bg-blue-700">
                <i class="fa-solid fa-user-injured"></i> Pacientes
            </a>

            <a href="#"
               class="flex items-center gap-3 p-3 rounded hover:bg-blue-700 opacity-60 cursor-not-allowed">
                <i class="fa-solid fa-user-doctor"></i> Médicos
            </a>

            <a href="#"
               class="flex items-center gap-3 p-3 rounded hover:bg-blue-700 opacity-60 cursor-not-allowed">
                <i class="fa-solid fa-calendar-check"></i> Citas
            </a>

            <a href="#"
               class="flex items-center gap-3 p-3 rounded hover:bg-blue-700 opacity-60 cursor-not-allowed">
                <i class="fa-solid fa-pills"></i> Medicamentos
            </a>

        </nav>

        <!-- Footer Sidebar -->
        <div class="p-4 border-t border-blue-700 text-sm">
            Sistema Médico v1.0
        </div>

    </aside>

    <!-- MAIN -->
    <div class="flex-1 flex flex-col">

        <!-- TOPBAR -->
        <header class="bg-white shadow flex justify-between items-center px-6 h-16">

            <!-- Mobile title -->
            <div class="md:hidden font-bold text-blue-700">
                🏥 Clínica
            </div>

            <!-- Search (future ready) -->
            <div class="hidden md:block w-1/3">
                <input type="text"
                       placeholder="Buscar pacientes..."
                       class="w-full border rounded-lg px-3 py-1 text-sm focus:ring focus:ring-blue-200">
            </div>

            <!-- Right -->
            <div class="flex items-center gap-4">

                <!-- Notifications -->
                <div class="relative">
                    <button class="text-gray-600 hover:text-blue-600">
                        <i class="fa-solid fa-bell"></i>
                    </button>
                    <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs px-1 rounded-full">
                        3
                    </span>
                </div>

                <!-- User dropdown -->
                <div class="relative group">

                    <button class="flex items-center gap-2 text-gray-700">
                        <i class="fa-solid fa-user-circle text-xl"></i>
                        {{ Auth::user()->name }}
                        <i class="fa-solid fa-chevron-down text-xs"></i>
                    </button>

                    <div class="absolute right-0 mt-2 w-48 bg-white shadow-lg rounded hidden group-hover:block z-50">

                        <a href="{{ route('profile.edit') }}"
                           class="block px-4 py-2 text-sm hover:bg-gray-100">
                            ⚙️ Perfil
                        </a>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="w-full text-left px-4 py-2 text-sm hover:bg-gray-100 text-red-600">
                                🚪 Cerrar sesión
                            </button>
                        </form>

                    </div>
                </div>

            </div>

        </header>

        <!-- PAGE HEADER -->
        @isset($header)
            <div class="bg-white border-b px-6 py-4 shadow-sm">
                {{ $header }}
            </div>
        @endisset

        <!-- CONTENT -->
        <main class="flex-1 p-6">
            {{ $slot }}
        </main>

        <!-- FOOTER -->
        <footer class="bg-white text-center text-sm text-gray-500 py-3 border-t">
            © {{ date('Y') }} Sistema Médico - Laravel | Todos los derechos reservados
        </footer>

    </div>
</div>

</body>
</html>