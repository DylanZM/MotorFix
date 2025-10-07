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
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">
                    @if(auth()->user()->role === 'admin')
                        Todos los diagnósticos
                    @else
                        Mis diagnósticos
                    @endif
                </h1>
                <p class="text-gray-600 dark:text-gray-400">
                    @if(auth()->user()->role === 'admin')
                        Gestiona todos los diagnósticos del sistema
                    @else
                        Gestiona los diagnósticos que has realizado
                    @endif
                </p>
            </div>
        </div>

        <div class="overflow-hidden w-full overflow-x-auto rounded-lg border border-gray-300 dark:border-gray-300">
            <table class="w-full text-left text-sm text-gray-900 dark:text-gray-100">
                <thead class="border-b border-gray-300 bg-gray-100 text-sm font-semibold text-gray-900 dark:border-gray-300 dark:bg-gray-700 dark:text-gray-100">
                    <tr>
                        <th class="p-4">Cliente</th>
                        <th class="p-4">Vehículo</th>
                        <th class="p-4">Placa</th>
                        <th class="p-4">Diagnóstico</th>
                        @if(auth()->user()->role === 'admin')
                            <th class="p-4">Mecánico</th>
                        @endif
                        <th class="p-4">Costo</th>
                        <th class="p-4">Estado</th>
                        <th class="p-4">Fecha</th>
                        <th class="p-4">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-300 dark:divide-gray-600">
                    @forelse($diagnostics as $diagnostic)
                        <tr class="">
                            <td class="p-4">
                                {{ optional($diagnostic->service->user)->name ?? '-' }}
                            </td>
                            <td class="p-4">
                                {{ optional($diagnostic->service->car)->brand }} {{ optional($diagnostic->service->car)->model }}
                            </td>
                            <td class="p-4">
                                {{ optional($diagnostic->service->car)->license_plate }}
                            </td>
                            <td class="p-4">
                                <div class="max-w-xs">
                                    <p class="truncate" title="{{ $diagnostic->diagnosis }}">
                                        {{ Str::limit($diagnostic->diagnosis, 50) }}
                                    </p>
                                </div>
                            </td>
                            @if(auth()->user()->role === 'admin')
                                <td class="p-4">{{ optional($diagnostic->mechanic)->name ?? '-' }}</td>
                            @endif
                            <td class="p-4">
                                @if($diagnostic->estimated_cost)
                                    ${{ number_format($diagnostic->estimated_cost, 2) }}
                                @else
                                    -
                                @endif
                            </td>
                            <td class="p-4">
                                <span class="inline-flex items-center rounded-full px-2 py-1 text-xs font-medium {{ $diagnostic->status === 'Resuelto' ? 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300' : 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-300' }}">
                                    {{ $diagnostic->status }}
                                </span>
                            </td>
                            <td class="p-4">{{ \Carbon\Carbon::parse($diagnostic->diagnosis_date)->format('d/m/Y') }}</td>
                            <td class="p-4">
                                <div class="flex gap-2">
                                    @if(auth()->user()->role === 'admin' || auth()->id() == $diagnostic->mechanic_id)
                                        <a href="{{ route('diagnostics.edit', $diagnostic->id) }}" 
                                           class="whitespace-nowrap rounded-lg bg-primary border border-primary px-3 py-2 text-center text-sm font-medium tracking-wide text-on-primary transition hover:opacity-75 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary active:opacity-100 active:outline-offset-0 disabled:cursor-not-allowed disabled:opacity-75 dark:border-primary-dark dark:bg-primary-dark dark:text-on-primary-dark dark:focus-visible:outline-primary-dark flex items-center gap-1">
                                            <svg class="mr-1 h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                            </svg>
                                            Editar
                                        </a>
                                    @endif
                                    
                                    <!-- Botón para ver detalles completos -->
                                    <button type="button" 
                                            onclick="openDiagnosticModal({{ json_encode([
                                                'client' => optional($diagnostic->service->user)->name ?? '-',
                                                'vehicle' => (optional($diagnostic->service->car)->brand ?? '') . ' ' . (optional($diagnostic->service->car)->model ?? ''),
                                                'license_plate' => optional($diagnostic->service->car)->license_plate ?? '-',
                                                'diagnosis' => $diagnostic->diagnosis,
                                                'cost' => $diagnostic->estimated_cost ? '$' . number_format($diagnostic->estimated_cost, 2) : '-',
                                                'status' => $diagnostic->status,
                                                'date' => \Carbon\Carbon::parse($diagnostic->diagnosis_date)->format('d/m/Y H:i'),
                                                'mechanic' => optional($diagnostic->mechanic)->name ?? '-'
                                            ]) }})"
                                            class="whitespace-nowrap rounded-lg bg-primary border border-primary px-3 py-2 text-center text-sm font-medium tracking-wide text-on-primary transition hover:opacity-75 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary active:opacity-100 active:outline-offset-0 disabled:cursor-not-allowed disabled:opacity-75 dark:border-primary-dark dark:bg-primary-dark dark:text-on-primary-dark dark:focus-visible:outline-primary-dark flex items-center gap-1 ">
                                        <svg class="mr-1 h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
                            <td colspan="{{ auth()->user()->role === 'admin' ? '9' : '8' }}" class="p-8 text-center text-gray-500 dark:text-gray-400">
                                @if(auth()->user()->role === 'admin')
                                    No hay diagnósticos registrados en el sistema.
                                @else
                                    No tienes diagnósticos registrados.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Modal para ver detalles del diagnóstico -->
    <div id="diagnosticModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/50 p-4">
        <div class="w-full max-w-md rounded-lg bg-white p-6 dark:bg-gray-800">
            <div class="mb-4 flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Detalles del diagnóstico</h3>
                <button onclick="closeDiagnosticModal()" class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                </button>
            </div>
            <div id="diagnosticModalContent" class="space-y-3 text-sm">
                <!-- El contenido se llenará dinámicamente -->
            </div>
        </div>
    </div>

    <script>
        function openDiagnosticModal(diagnostic) {
            const modal = document.getElementById('diagnosticModal');
            const content = document.getElementById('diagnosticModalContent');
            
            content.innerHTML = `
                <div class="grid grid-cols-1 gap-3">
                    <div><strong class="text-gray-700 dark:text-gray-300">Cliente:</strong> <span class="text-gray-900 dark:text-white">${diagnostic.client}</span></div>
                    <div><strong class="text-gray-700 dark:text-gray-300">Vehículo:</strong> <span class="text-gray-900 dark:text-white">${diagnostic.vehicle}</span></div>
                    <div><strong class="text-gray-700 dark:text-gray-300">Placa:</strong> <span class="text-gray-900 dark:text-white">${diagnostic.license_plate}</span></div>
                    ${diagnostic.mechanic ? `<div><strong class="text-gray-700 dark:text-gray-300">Mecánico:</strong> <span class="text-gray-900 dark:text-white">${diagnostic.mechanic}</span></div>` : ''}
                    <div><strong class="text-gray-700 dark:text-gray-300">Costo estimado:</strong> <span class="text-gray-900 dark:text-white">${diagnostic.cost}</span></div>
                    <div><strong class="text-gray-700 dark:text-gray-300">Estado:</strong> <span class="text-gray-900 dark:text-white">${diagnostic.status}</span></div>
                    <div><strong class="text-gray-700 dark:text-gray-300">Fecha:</strong> <span class="text-gray-900 dark:text-white">${diagnostic.date}</span></div>
                    <div><strong class="text-gray-700 dark:text-gray-300">Diagnóstico completo:</strong></div>
                    <div class="rounded-lg bg-gray-50 p-3 text-gray-900 dark:bg-gray-700 dark:text-white">${diagnostic.diagnosis}</div>
                </div>
            `;
            
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeDiagnosticModal() {
            const modal = document.getElementById('diagnosticModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        // Cerrar modal al hacer clic fuera
        document.getElementById('diagnosticModal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeDiagnosticModal();
            }
        });
    </script>
</x-layouts.app>