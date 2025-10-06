
<x-layouts.app>
    <div class="max-w-4xl mx-auto py-8">
        <h1 class="text-2xl font-bold mb-6">Mis diagnósticos</h1>
        <table class="w-full text-left text-sm border">
            <thead>
                <tr>
                    <th class="p-2">Servicio</th>
                    <th class="p-2">Vehículo</th>
                    <th class="p-2">Diagnóstico</th>
                    <th class="p-2">Mecánico</th>
                    <th class="p-2">Estado</th>
                    <th class="p-2">Fecha</th>
                </tr>
            </thead>
            <tbody>
                @forelse($diagnostics as $diagnostic)
                    <tr>
                        <td class="p-2">{{ $diagnostic->service->id }}</td>
                        <td class="p-2">
                            {{ optional($diagnostic->service->car)->brand }} {{ optional($diagnostic->service->car)->model }}<br>
                            <span class="text-xs text-gray-500">Placa: {{ optional($diagnostic->service->car)->license_plate }}</span>
                        </td>
                        <td class="p-2">{{ $diagnostic->diagnosis }}</td>
                        <td class="p-2">{{ optional($diagnostic->mechanic)->name ?? '-' }}</td>
                        <td class="p-2">{{ $diagnostic->status }}</td>
                        <td class="p-2">{{ \Carbon\Carbon::parse($diagnostic->diagnosis_date)->format('d/m/Y') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="p-4 text-center text-gray-500">No tienes diagnósticos registrados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-layouts.app>