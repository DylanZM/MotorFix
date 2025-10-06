<div class="space-y-6">
    @if (session()->has('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg dark:bg-green-900/30 dark:border-green-600 dark:text-green-300">
            {{ session('success') }}
        </div>
    @endif

    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white mb-5">Solicitudes de Servicio</h1>
            <p class="text-gray-600 dark:text-gray-400">Gestiona las solicitudes de servicio de los clientes</p>
        </div>
    </div>

    <div class="flex flex-col md:flex-row gap-4 items-end">
        <div class="flex-1">
            <label for="search" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                Buscar servicios
            </label>
            <input type="text" 
                   wire:model.live="search"
                   id="search"
                   placeholder="Buscar por nombre o placa"
                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 dark:border-gray-300 dark:bg-gray-700 dark:text-white">
        </div>
    </div>

    <div class="overflow-hidden w-full overflow-x-auto rounded-lg border border-gray-300 dark:border-gray-300 mt-4">
        <table class="w-full text-left text-sm text-gray-900 dark:text-gray-100">
            <thead class="border-b border-gray-300 bg-gray-100 text-sm font-semibold text-gray-900 dark:border-gray-300 dark:bg-gray-700 dark:text-gray-100">
                <tr>
                    @if(auth()->user()->role !== 'mechanic')
                        <th class="p-4">ID</th>
                    @endif
                    <th class="p-4">Cliente</th>
                    <th class="p-4">Vehículo</th>
                    <th class="p-4">Placa</th>
                    <th class="p-4">Problema</th>
                    <th class="p-4">Fecha Solicitud</th>
                    <th class="p-4">Estado</th>
                    <th class="p-4">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-300 dark:divide-gray-600">
                @forelse($services as $service)
                    @php
                        $searchLower = Str::lower($search ?? '');
                        $userName = Str::lower(optional($service->user)->name ?? '');
                        $licensePlate = Str::lower(optional($service->car)->license_plate ?? '');
                    @endphp
                    @if(empty($searchLower) || Str::contains($userName, $searchLower) || Str::contains($licensePlate, $searchLower))
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                            @if(auth()->user()->role !== 'mechanic')
                                <td class="p-4">{{ $service->id }}</td>
                            @endif
                            <td class="p-4">
                                {{ optional($service->user)->name ?? 'Sin cliente' }}
                                <br>
                                <span class="text-xs text-gray-500">{{ optional($service->user)->email }}</span>
                            </td>
                            <td class="p-4">
                                {{ optional($service->car)->brand ?? 'Sin vehículo' }} 
                                {{ optional($service->car)->model ?? '' }}
                            </td>
                            <td class="p-4">
                                {{ optional($service->car)->license_plate ?? '-' }}
                            </td>
                            <td class="p-4">
                                {{ $service->problem->description ?? '-' }}
                            </td>
                            <td class="p-4">
                                {{ $service->request_date ? \Carbon\Carbon::parse($service->request_date)->format('d/m/Y') : '-' }}
                            </td>
                            <td class="p-4">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                    @if($service->status === 'Pendiente') bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-300
                                    @elseif($service->status === 'En proceso') bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300
                                    @else bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300 @endif">
                                    {{ $service->status }}
                                </span>
                            </td>
                            <td class="p-4 flex flex-wrap gap-2">
                                @if(auth()->user()->role === 'admin')
                                    <form action="{{ route('services.destroy', $service->id) }}" method="POST" class="inline" onsubmit="return confirm('¿Seguro que deseas eliminar este servicio?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="bg-red-500 border border-red-500 text-white rounded-lg px-3 py-2 text-sm font-medium hover:opacity-75 transition">Eliminar</button>
                                    </form>
                                @endif
                                @if(auth()->user()->role === 'mechanic')
                                    @if($service->status !== 'Resuelto')
                                        <a href="{{ route('diagnostics.create', ['service_id' => $service->id]) }}"
                                           class="whitespace-nowrap rounded-lg bg-blue-500 border border-blue-500 px-3 py-2 text-center text-sm font-medium text-white hover:opacity-75 transition">
                                            Diagnosticar
                                        </a>
                                    @endif
                                    @if($service->diagnostic)
                                        <a href="{{ route('diagnostics.edit', $service->diagnostic->id) }}"
                                           class="whitespace-nowrap rounded-lg bg-green-500 border border-green-500 px-3 py-2 text-center text-sm font-medium text-white hover:opacity-75 transition">
                                            Editar diagnóstico
                                        </a>
                                    @endif
                                @endif
                                {{-- Se eliminaron los botones de editar servicio --}}
                            </td>
                        </tr>
                    @endif
                @empty
                    <tr>
                        <td colspan="8" class="p-8 text-center text-gray-500 dark:text-gray-400">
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