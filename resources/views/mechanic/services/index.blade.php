<!-- filepath: c:\xampp\htdocs\MotorFix\resources\views\mechanic\services\index.blade.php -->
<x-layouts.app>
    <div class="space-y-6">
        <!-- Mensajes de éxito/error -->
        @if (session()->has('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg dark:bg-green-900/30 dark:border-green-600 dark:text-green-300">
                {{ session('success') }}
            </div>
        @endif

        @if (session()->has('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg dark:bg-red-900/30 dark:border-red-600 dark:text-red-300">
                {{ session('error') }}
            </div>
        @endif

        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">Servicios asignados</h1>
                <p class="text-gray-600 dark:text-gray-400">Servicios pendientes y en proceso que requieren atención</p>
            </div>
        </div>

        <div class="overflow-hidden w-full overflow-x-auto rounded-lg border border-gray-300 dark:border-gray-300">
            <table class="w-full text-left text-sm text-gray-900 dark:text-gray-100">
                <thead class="border-b border-gray-300 bg-gray-100 text-sm font-semibold text-gray-900 dark:border-gray-300 dark:bg-gray-700 dark:text-gray-100">
                    <tr>
                        <th class="p-4">Cliente</th>
                        <th class="p-4">Vehículo</th>
                        <th class="p-4">Placa</th>
                        <th class="p-4">Fecha de solicitud</th>
                        <th class="p-4">Estado</th>
                        <th class="p-4">Problemas</th> <!-- NUEVA COLUMNA -->
                        <th class="p-4">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-300 dark:divide-gray-600">
                    @forelse($services as $service)
                        <tr>
                            <td class="p-4">
                                <div>
                                    <div class="font-medium">{{ $service->user->name }}</div>
                                    <div class="text-sm text-gray-500">{{ $service->user->email }}</div>
                                </div>
                            </td>
                            <td class="p-4">
                                <div class="font-medium">{{ $service->car->brand }} {{ $service->car->model }}</div>
                                <div class="text-sm text-gray-500">{{ $service->car->year }}</div>
                            </td>
                            <td class="p-4">
                                <span class="font-mono text-sm">{{ $service->car->license_plate }}</span>
                            </td>
                            <td class="p-4">
                                {{ \Carbon\Carbon::parse($service->request_date)->format('d/m/Y H:i') }}
                            </td>
                            <td class="p-4">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                    @if($service->status === 'Pendiente')
                                        bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-300
                                    @elseif($service->status === 'En proceso')
                                        bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300
                                    @elseif($service->status === 'Resuelto')
                                        bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300
                                    @endif
                                ">
                                    {{ $service->status }}
                                </span>
                            </td>
                            <td class="p-4">
                                @if($service->problems && $service->problems->count())
                                    <ul class="list-disc pl-4 space-y-1">
                                        @foreach($service->problems as $problem)
                                            <li class="text-xs text-gray-700 dark:text-gray-200">
                                                {{ $problem->description }}
                                            </li>
                                        @endforeach
                                    </ul>
                                @else
                                    <span class="text-gray-400 text-xs">Sin problemas reportados</span>
                                @endif
                            </td>
                            <td class="p-4">
                                <div class="flex items-center gap-2">
                                    @if($service->status === 'Pendiente')
                                        <a href="{{ route('diagnostics.create', $service->id) }}" 
                                           class="whitespace-nowrap rounded-lg bg-primary border border-primary px-3 py-2 text-center text-sm font-medium tracking-wide text-on-primary transition hover:opacity-75 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary active:opacity-100 active:outline-offset-0 disabled:cursor-not-allowed disabled:opacity-75 dark:border-primary-dark dark:bg-primary-dark dark:text-on-primary-dark dark:focus-visible:outline-primary-dark flex items-center gap-1">
                                            <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                            </svg>
                                            Crear 
                                        </a>
                                    @endif
                                    <button onclick="showServiceDetails({{ json_encode($service) }})" 
                                            class="whitespace-nowrap rounded-lg bg-primary border border-primary px-3 py-2 text-center text-sm font-medium tracking-wide text-on-primary transition hover:opacity-75 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary active:opacity-100 active:outline-offset-0 disabled:cursor-not-allowed disabled:opacity-75 dark:border-primary-dark dark:bg-primary-dark dark:text-on-primary-dark dark:focus-visible:outline-primary-dark flex items-center gap-1">
                                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 616 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                        </svg>
                                        Ver 
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-8 text-center text-gray-500 dark:text-gray-400">
                                <div class="flex flex-col items-center">
                                    <p class="text-lg font-medium">No hay servicios asignados</p>
                                    <p class="text-sm">Actualmente no tienes servicios pendientes o en proceso.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal para ver detalles del servicio -->
    <div id="serviceModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4">
        <div class="w-full max-w-2xl rounded-lg bg-white p-6 dark:bg-gray-800">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Detalles del servicio</h3>
                <button onclick="closeServiceModal()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            <div id="serviceDetails" class="space-y-4">
                <!-- Los detalles se cargarán aquí dinámicamente -->
            </div>
            <div class="flex justify-end mt-6">
                <button onclick="closeServiceModal()" 
                        class="px-4 py-2 text-sm font-medium text-white bg-gray-600 hover:bg-gray-700 border-2 border-gray-600 hover:border-gray-700 rounded-lg shadow-md dark:bg-gray-600 dark:text-gray-300 dark:hover:bg-gray-500 transition-all duration-200">
                    Cerrar
                </button>
            </div>
        </div>
    </div>

    <script>
        function showServiceDetails(service) {
            const modal = document.getElementById('serviceModal');
            const detailsContainer = document.getElementById('serviceDetails');
            
            let problemsHtml = '';
            if (service.problems && service.problems.length > 0) {
                problemsHtml = `
                    <div>
                        <h4 class="font-semibold text-gray-900 dark:text-white mb-2">Problemas reportados</h4>
                        <ul class="list-disc pl-4 space-y-1">
                            ${service.problems.map(p => `<li class="text-xs text-gray-700 dark:text-gray-200">${p.description}</li>`).join('')}
                        </ul>
                    </div>
                `;
            } else {
                problemsHtml = `<div><h4 class="font-semibold text-gray-900 dark:text-white mb-2">Problemas reportados</h4><span class="text-gray-400 text-xs">Sin problemas reportados</span></div>`;
            }

            detailsContainer.innerHTML = `
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <h4 class="font-semibold text-gray-900 dark:text-white mb-2">Información del cliente</h4>
                        <p><span class="font-medium">Nombre:</span> ${service.user.name}</p>
                        <p><span class="font-medium">Email:</span> ${service.user.email}</p>
                    </div>
                    <div>
                        <h4 class="font-semibold text-gray-900 dark:text-white mb-2">Información del vehículo</h4>
                        <p><span class="font-medium">Vehículo:</span> ${service.car.brand} ${service.car.model}</p>
                        <p><span class="font-medium">Año:</span> ${service.car.year}</p>
                        <p><span class="font-medium">Placa:</span> ${service.car.license_plate}</p>
                        <p><span class="font-medium">Color:</span> ${service.car.color}</p>
                    </div>
                </div>
                <div>
                    <h4 class="font-semibold text-gray-900 dark:text-white mb-2">Detalles del servicio</h4>
                    <p><span class="font-medium">Fecha de solicitud:</span> ${new Date(service.request_date).toLocaleString('es-ES')}</p>
                    <p><span class="font-medium">Estado:</span> <span class="px-2 py-1 rounded text-sm ${service.status === 'Pendiente' ? 'bg-yellow-100 text-yellow-800' : service.status === 'En proceso' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800'}">${service.status}</span></p>
                </div>
                ${problemsHtml}
            `;
            
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeServiceModal() {
            const modal = document.getElementById('serviceModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        // Cerrar modal al hacer clic fuera
        document.getElementById('serviceModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeServiceModal();
            }
        });
    </script>
</x-layouts.app>