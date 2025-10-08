<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>MotorFix - Sistema de Gestión Automotriz</title>

        <link rel="icon" href="{{ asset('img/MotorFixlogoicon.ico') }}" type="image/x-icon">
        <link rel="shortcut icon" href="{{ asset('img/MotorFixlogoicon.ico') }}" type="image/x-icon">
        <link rel="apple-touch-icon" href="{{ asset('img/MotorFixlogoicon.ico') }}">

        <!-- fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

        <!-- tailwind CSS -->
        <script src="https://cdn.tailwindcss.com"></script>
        <script>
            tailwind.config = {
                theme: {
                    extend: {
                        colors: {
                            'primary': {
                                50: '#f0f9ff',
                                100: '#e0f2fe',
                                200: '#bae6fd',
                                300: '#7dd3fc',
                                400: '#38bdf8',
                                500: '#0ea5e9',
                                600: '#0284c7',
                                700: '#0369a1',
                                800: '#075985',
                                900: '#0c4a6e',
                                950: '#082f49',
                            },
                            'on-primary': '#ffffff',
                            'surface-alt': '#f8fafc',
                            'on-surface': '#1e293b',
                            'outline': '#cbd5e1',
                        }
                    }
                }
            }
        </script>
    </head>
    <body class="bg-white dark:bg-zinc-800 text-gray-900 dark:text-gray-100 antialiased">
        <!-- Header -->
        <header class="bg-white dark:bg-zinc-900 shadow-sm border-b border-zinc-200 dark:border-zinc-700">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between items-center py-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0 flex items-center">
                            
                            <div class="flex-shrink-0">
                                <img src="{{ asset('img/MotorFixlogo.png') }}" alt="MotorFix Logo" class="w-12 h-12" />
                            </div>
                            <div class="flex flex-col ml-3">
                                <span class="text-xl font-bold text-gray-900 dark:text-white">MotorFix</span>
                                <span class="text-xs text-gray-500 dark:text-gray-400">Sistema de Gestión</span>
                            </div>
                        </div>
                    </div>

                    @if (Route::has('login'))
                        <nav class="flex items-center space-x-4">
                            @auth
                                <a href="{{ auth()->user()->role === 'admin' ? route('dashboard') : (auth()->user()->role === 'mechanic' ? route('mechanic.dashboard') : route('user.dashboard')) }}" 
                                   class="whitespace-nowrap rounded-lg bg-primary-600 border border-primary-600 px-4 py-2 text-center text-sm font-medium tracking-wide text-white transition hover:bg-primary-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-600">
                                    Dashboard
                                </a>
                            @else
                                <a href="{{ route('login') }}" 
                                   class="whitespace-nowrap rounded-lg border-2 border-white px-4 py-2 text-center text-sm font-medium tracking-wide text-white transition hover:bg-white hover:text-primary-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                                    Iniciar Sesión
                                </a>

                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" 
                                       class="whitespace-nowrap rounded-lg bg-primary-600 border border-primary-600 px-4 py-2 text-center text-sm font-medium tracking-wide text-white transition hover:bg-primary-700 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-600">
                                        Registrarse
                                    </a>
                                @endif
                            @endauth
                        </nav>
                    @endif
                </div>
            </div>
        </header>

        <!-- Hero Section -->
        <main class="min-h-screen">
            <div class="relative bg-gradient-to-br from-primary-600 via-primary-700 to-primary-800 dark:from-zinc-800 dark:via-zinc-900 dark:to-black">
                <div class="absolute inset-0 bg-black opacity-20"></div>
                <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24">
                    <div class="text-center">
                        <h1 class="text-4xl md:text-6xl font-bold text-white mb-6">
                            Bienvenido a <span class="text-primary-300">MotorFix</span>
                        </h1>
                        <p class="text-xl md:text-2xl text-gray-200 mb-8 max-w-3xl mx-auto">
                            Sistema integral de gestión automotriz para talleres profesionales
                        </p>
                        <div class="flex flex-col sm:flex-row gap-4 justify-center">
                            @auth
                                <a href="{{ auth()->user()->role === 'admin' ? route('dashboard') : (auth()->user()->role === 'mechanic' ? route('mechanic.dashboard') : route('user.dashboard')) }}" 
                                   class="whitespace-nowrap rounded-lg bg-primary-500 border border-primary-500 px-8 py-4 text-center text-lg font-medium tracking-wide text-white transition hover:bg-primary-600 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-500">
                                    Ir al Dashboard
                                </a>
                            @else
                                <a href="{{ route('register') }}" 
                                   class="whitespace-nowrap rounded-lg bg-primary-500 border border-primary-500 px-8 py-4 text-center text-lg font-medium tracking-wide text-white transition hover:bg-primary-600 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-500">
                                    Comenzar Ahora
                                </a>
                                <a href="{{ route('login') }}" 
                                   class="whitespace-nowrap rounded-lg border-2 border-white px-8 py-4 text-center text-lg font-medium tracking-wide text-white transition hover:bg-white hover:text-primary-800 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-white">
                                    Iniciar Sesión
                                </a>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>

            <!-- Features Section -->
            <div class="py-24 bg-surface-alt dark:bg-zinc-900">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="text-center mb-16">
                        <h2 class="text-3xl md:text-4xl font-bold text-gray-900 dark:text-white mb-4">
                            Funcionalidades del Sistema
                        </h2>
                        <p class="text-lg text-gray-600 dark:text-gray-400 max-w-2xl mx-auto">
                            Todo lo que necesitas para gestionar tu taller automotriz de manera eficiente
                        </p>
                    </div>

                    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8">
                        <!-- Gestión de Usuarios -->
                        <div class="bg-white dark:bg-zinc-800 p-6 rounded-xl border border-zinc-200 dark:border-zinc-700 hover:shadow-lg transition duration-200">
                            <div class="w-12 h-12 bg-primary-100 dark:bg-primary-900 rounded-lg flex items-center justify-center mb-4">
                                <svg class="w-6 h-6 text-primary-600 dark:text-primary-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                                </svg>
                            </div>
                            <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">Gestión de Usuarios</h3>
                            <p class="text-gray-600 dark:text-gray-400">Administra clientes, mecánicos y personal del taller con roles específicos.</p>
                        </div>

                        <!-- Control de Vehículos -->
                        <div class="bg-white dark:bg-zinc-800 p-6 rounded-xl border border-zinc-200 dark:border-zinc-700 hover:shadow-lg transition duration-200">
                            <div class="w-12 h-12 bg-green-100 dark:bg-green-900 rounded-lg flex items-center justify-center mb-4">
                                <svg class="w-6 h-6 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 6h3l3 3v6H5V9l3-3h5z"></path>
                                </svg>
                            </div>
                            <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">Registro de Vehículos</h3>
                            <p class="text-gray-600 dark:text-gray-400">Los clientes pueden registrar sus vehículos con marca, modelo, año y placa.</p>
                        </div>

                        <!-- Solicitudes de Servicio -->
                        <div class="bg-white dark:bg-zinc-800 p-6 rounded-xl border border-zinc-200 dark:border-zinc-700 hover:shadow-lg transition duration-200">
                            <div class="w-12 h-12 bg-yellow-100 dark:bg-yellow-900 rounded-lg flex items-center justify-center mb-4">
                                <svg class="w-6 h-6 text-yellow-600 dark:text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                                </svg>
                            </div>
                            <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">Solicitudes de Servicio</h3>
                            <p class="text-gray-600 dark:text-gray-400">Los clientes pueden solicitar servicios describiendo los problemas de sus vehículos.</p>
                        </div>

                        <!-- Diagnósticos -->
                        <div class="bg-white dark:bg-zinc-800 p-6 rounded-xl border border-zinc-200 dark:border-zinc-700 hover:shadow-lg transition duration-200">
                            <div class="w-12 h-12 bg-purple-100 dark:bg-purple-900 rounded-lg flex items-center justify-center mb-4">
                                <svg class="w-6 h-6 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                            </div>
                            <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">Diagnósticos Técnicos</h3>
                            <p class="text-gray-600 dark:text-gray-400">Los mecánicos crean diagnósticos detallados con estimación de costos y estado del trabajo.</p>
                        </div>

                        <!-- Gestión por Roles -->
                        <div class="bg-white dark:bg-zinc-800 p-6 rounded-xl border border-zinc-200 dark:border-zinc-700 hover:shadow-lg transition duration-200">
                            <div class="w-12 h-12 bg-blue-100 dark:bg-blue-900 rounded-lg flex items-center justify-center mb-4">
                                <svg class="w-6 h-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                                </svg>
                            </div>
                            <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">Sistema de Roles</h3>
                            <p class="text-gray-600 dark:text-gray-400">Administradores, mecánicos y clientes con accesos y funcionalidades específicas.</p>
                        </div>

                        <!-- Seguimiento de Estados -->
                        <div class="bg-white dark:bg-zinc-800 p-6 rounded-xl border border-zinc-200 dark:border-zinc-700 hover:shadow-lg transition duration-200">
                            <div class="w-12 h-12 bg-red-100 dark:bg-red-900 rounded-lg flex items-center justify-center mb-4">
                                <svg class="w-6 h-6 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                </svg>
                            </div>
                            <h3 class="text-xl font-semibold text-gray-900 dark:text-white mb-2">Seguimiento de Estados</h3>
                            <p class="text-gray-600 dark:text-gray-400">Monitoreo completo desde solicitud pendiente hasta servicio resuelto.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- CTA Section -->
            <div class="bg-gradient-to-r from-primary-600 to-primary-800 dark:from-zinc-800 dark:to-zinc-900 py-16">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                    <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">
                        ¿Listo para optimizar tu taller?
                    </h2>
                    <p class="text-lg text-gray-200 mb-8 max-w-2xl mx-auto">
                        Únete a los talleres que ya confían en MotorFix para gestionar su negocio de manera eficiente.
                    </p>
                    @guest
                        <a href="{{ route('register') }}" 
                           class="whitespace-nowrap rounded-lg bg-primary-500 border border-primary-500 px-8 py-4 text-center text-lg font-medium tracking-wide text-white transition hover:bg-primary-600 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary-500 inline-block">
                            Comenzar Gratis
                        </a>
                    @endguest
                </div>
            </div>
        </main>

        <!-- Footer -->
        <footer class="bg-zinc-800 dark:bg-black text-white py-8">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex flex-col md:flex-row justify-between items-center">
                    <div class="flex items-center mb-4 md:mb-0">
                        <img src="{{ asset('img/motorfix1.png') }}" alt="MotorFix Logo" class="w-6 h-6" />
                        <span class="ml-2 text-lg font-semibold">MotorFix</span>
                    </div>
                    <p class="text-gray-400 text-sm">
                        © {{ date('Y') }} MotorFix. Sistema de gestión automotriz profesional.
                    </p>
                </div>
            </div>
        </footer>
    </body>
</html>