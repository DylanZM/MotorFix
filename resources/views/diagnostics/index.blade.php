
<x-layouts.app>
    <div class="space-y-6">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">Mis diagnósticos</h1>
                <p class="text-gray-600 dark:text-gray-400">Consulta los diagnósticos realizados a tus vehículos</p>
            </div>
        </div>

        <div class="overflow-hidden w-full overflow-x-auto rounded-lg border border-gray-300 dark:border-gray-300">
            <table class="w-full text-left text-sm text-gray-900 dark:text-gray-100">
                <thead class="border-b border-gray-300 bg-gray-100 text-sm font-semibold text-gray-900 dark:border-gray-300 dark:bg-gray-700 dark:text-gray-100">
                    <tr>
                        <th class="p-4">Vehículo</th>
                        <th class="p-4">Placa</th>
                        <th class="p-4">Diagnóstico</th>
                        <th class="p-4">Mecánico</th>
                        <th class="p-4">Estado</th>
                        <th class="p-4">Fecha</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-300 dark:divide-gray-600">
                    @forelse($diagnostics as $diagnostic)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                            <td class="p-4">
                                {{ optional($diagnostic->service->car)->brand }} {{ optional($diagnostic->service->car)->model }}
                            </td>
                            <td class="p-4">
                                {{ optional($diagnostic->service->car)->license_plate }}
                            </td>
                            <td class="p-4">{{ $diagnostic->diagnosis }}</td>
                            <td class="p-4">{{ optional($diagnostic->mechanic)->name ?? '-' }}</td>
                            <td class="p-4">{{ $diagnostic->status }}</td>
                            <td class="p-4">{{ \Carbon\Carbon::parse($diagnostic->diagnosis_date)->format('d/m/Y') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="p-8 text-center text-gray-500 dark:text-gray-400">
                                No tienes diagnósticos registrados.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-layouts.app>