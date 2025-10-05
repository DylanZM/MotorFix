<div class="space-y-6">
    @if (session()->has('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg dark:bg-green-900/30 dark:border-green-600 dark:text-green-300">
            {{ session('success') }}
        </div>
    @endif

    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Solicitudes de Servicio</h1>
            <p class="text-gray-600 dark:text-gray-400">Gestiona las solicitudes de servicio de los clientes</p>
        </div>
        <a href="{{ route('services.create') }}" 
           class="whitespace-nowrap rounded-lg bg-primary border border-primary px-4 py-2 text-center text-sm font-medium tracking-wide text-on-primary transition hover:opacity-75 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary active:opacity-100 active:outline-offset-0 disabled:cursor-not-allowed disabled:opacity-75 dark:border-primary-dark dark:bg-primary-dark dark:text-on-primary-dark dark:focus-visible:outline-primary-dark flex items-center gap-2" 
           role="button">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-5 h-5">
                <path d="M10.75 4.75a.75.75 0 0 0-1.5 0v4.5h-4.5a.75.75 0 0 0 0 1.5h4.5v4.5a.75.75 0 0 0 1.5 0v-4.5h4.5a.75.75 0 0 0 0-1.5h-4.5v-4.5Z"/>
            </svg>
            Nueva Solicitud
        </a>
    </div>

    <div class="overflow-hidden w-full overflow-x-auto rounded-lg border border-gray-300 dark:border-gray-300">
        <table class="w-full text-left text-sm text-gray-900 dark:text-gray-100">
            <thead class="border-b border-gray-300 bg-gray-100 text-sm font-semibold text-gray-900 dark:border-gray-300 dark:bg-gray-700 dark:text-gray-100">
                <tr>
                    <th class="p-4">ID</th>
                    <th class="p-4">Cliente</th>
                    <th class="p-4">Vehículo</th>
                    <th class="p-4">Fecha Solicitud</th>
                    <th class="p-4">Estado</th>
                    <th class="p-4">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-300 dark:divide-gray-600">
                @forelse($services as $service)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                        <td class="p-4">{{ $service->id }}</td>
                        <td class="p-4">
                            {{ optional($service->user)->name ?? 'Sin cliente' }}
                            <br>
                            <span class="text-xs text-gray-500">{{ optional($service->user)->email }}</span>
                        </td>
                        <td class="p-4">
                            {{ optional($service->car)->brand ?? 'Sin vehículo' }} 
                            {{ optional($service->car)->model ?? '' }}
                            <br>
                            <span class="text-xs text-gray-500">Placa: {{ optional($service->car)->plate ?? '-' }}</span>
                        </td>
                        <td class="p-4">{{ $service->request_date ? \Carbon\Carbon::parse($service->request_date)->format('d/m/Y H:i') : '-' }}</td>
                        <td class="p-4">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                @if($service->status === 'Pendiente') bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-300
                                @elseif($service->status === 'En proceso') bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300
                                @else bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300 @endif">
                                {{ $service->status }}
                            </span>
                        </td>
                        <td class="p-4">
                            <a href="{{ route('services.edit', $service->id) }}"
                               class="whitespace-nowrap rounded-lg bg-primary border border-primary px-3 py-2 text-center text-sm font-medium tracking-wide text-on-primary transition hover:opacity-75 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary active:opacity-100 active:outline-offset-0 disabled:cursor-not-allowed disabled:opacity-75 dark:border-primary-dark dark:bg-primary-dark dark:text-on-primary-dark dark:focus-visible:outline-primary-dark flex items-center gap-1">
                                Editar
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-8 text-center text-gray-500 dark:text-gray-400">
                            No hay solicitudes registradas.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($services->hasPages())
        <div class="mt-6">
            {{ $services->links() }}
        </div>
    @endif
</div>