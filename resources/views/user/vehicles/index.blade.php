
<x-layouts.app>
    <div class="space-y-6">
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg dark:bg-green-900/30 dark:border-green-600 dark:text-green-300">
                {{ session('success') }}
            </div>
        @endif

        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">Mis vehículos</h1>
                <p class="text-gray-600 dark:text-gray-400">Gestiona tus vehículos registrados</p>
            </div>
            <a href="{{ route('user.vehicles.create') }}"
               class="whitespace-nowrap rounded-lg bg-primary border border-primary px-4 py-2 text-center text-sm font-medium tracking-wide text-on-primary transition hover:opacity-75 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary active:opacity-100 active:outline-offset-0 disabled:cursor-not-allowed disabled:opacity-75 dark:border-primary-dark dark:bg-primary-dark dark:text-on-primary-dark dark:focus-visible:outline-primary-dark flex items-center gap-2"
               role="button">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20" stroke="currentColor" class="w-5 h-5">
                    <path d="M10.75 4.75a.75.75 0 0 0-1.5 0v4.5h-4.5a.75.75 0 0 0 0 1.5h4.5v4.5a.75.75 0 0 0 1.5 0v-4.5h4.5a.75.75 0 0 0 0-1.5h-4.5v-4.5Z"/>
                </svg>
                Registrar vehículo
            </a>
        </div>

        <div class="overflow-hidden w-full overflow-x-auto rounded-lg border border-gray-300 dark:border-gray-300">
            <table class="w-full text-left text-sm text-gray-900 dark:text-gray-100">
                <thead class="border-b border-gray-300 bg-gray-100 text-sm font-semibold text-gray-900 dark:border-gray-300 dark:bg-gray-700 dark:text-gray-100">
                    <tr>
                        <th class="p-4">Marca</th>
                        <th class="p-4">Modelo</th>
                        <th class="p-4">Año</th>
                        <th class="p-4">Placa</th>
                        <th class="p-4">Observaciones</th>
                        <th class="p-4">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-300 dark:divide-gray-600">
                    @forelse($cars as $car)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                            <td class="p-4">{{ $car->brand }}</td>
                            <td class="p-4">{{ $car->model }}</td>
                            <td class="p-4">{{ $car->year }}</td>
                            <td class="p-4">{{ $car->license_plate }}</td>
                            <td class="p-4">{{ $car->observations }}</td>
                            <td class="p-4">
                                <div class="flex gap-2">
                                    <a href="{{ route('user.vehicles.edit', $car->id) }}" class="whitespace-nowrap rounded-lg bg-primary border border-primary px-4 py-2 text-center text-sm font-medium tracking-wide text-on-primary transition hover:opacity-75 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary active:opacity-100 active:outline-offset-0 disabled:cursor-not-allowed disabled:opacity-75 dark:border-primary-dark dark:bg-primary-dark dark:text-on-primary-dark dark:focus-visible:outline-primary-dark flex items-center gap-25">Editar</a>
                                    <form action="{{ route('user.vehicles.destroy', $car->id) }}" method="POST" class="inline" onsubmit="return confirm('¿Seguro que deseas eliminar este vehículo?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="whitespace-nowrap rounded-lg bg-red-500 border border-red-500 px-3 py-2 text-sm text-white hover:opacity-75">Eliminar</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-8 text-center text-gray-500 dark:text-gray-400">
                                No tienes vehículos registrados.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layouts.app>