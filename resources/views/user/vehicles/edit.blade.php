
<x-layouts.app>
    <div class="max-w-2xl mx-auto py-8">
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">Editar vehículo</h1>
        <form method="POST" action="{{ route('user.vehicles.update', $car->id) }}" class="space-y-6">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label>Marca</label>
                    <input type="text" name="brand" value="{{ old('brand', $car->brand) }}" required
                        class="w-full rounded-lg border border-outline bg-surface-alt px-2 py-2 text-sm focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary disabled:cursor-not-allowed disabled:opacity-75 dark:border-outline-dark dark:bg-surface-dark-alt/50 dark:focus-visible:outline-primary-dark">
                </div>
                <div>
                    <label>Modelo</label>
                    <input type="text" name="model" value="{{ old('model', $car->model) }}" required
                        class="w-full rounded-lg border border-outline bg-surface-alt px-2 py-2 text-sm focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary disabled:cursor-not-allowed disabled:opacity-75 dark:border-outline-dark dark:bg-surface-dark-alt/50 dark:focus-visible:outline-primary-dark">
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label>Año</label>
                    <input type="number" name="year" value="{{ old('year', $car->year) }}" required
                        class="w-full rounded-lg border border-outline bg-surface-alt px-2 py-2 text-sm focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary disabled:cursor-not-allowed disabled:opacity-75 dark:border-outline-dark dark:bg-surface-dark-alt/50 dark:focus-visible:outline-primary-dark">
                </div>
                <div>
                    <label>Placa</label>
                    <input type="text" name="license_plate" value="{{ old('license_plate', $car->license_plate) }}" required
                        class="w-full rounded-lg border border-outline bg-surface-alt px-2 py-2 text-sm focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary disabled:cursor-not-allowed disabled:opacity-75 dark:border-outline-dark dark:bg-surface-dark-alt/50 dark:focus-visible:outline-primary-dark">
                </div>
            </div>
            <div>
                <label>Observaciones</label>
                <textarea name="observations"
                    class="w-full rounded-lg border border-outline bg-surface-alt px-2 py-2 text-sm focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary disabled:cursor-not-allowed disabled:opacity-75 dark:border-outline-dark dark:bg-surface-dark-alt/50 dark:focus-visible:outline-primary-dark">{{ old('observations', $car->observations) }}</textarea>
            </div>
            <div class="flex gap-4 pt-6">
                <a href="{{ route('user.vehicles') }}" class="bg-red-500 border border-red-500 text-white rounded-xl px-4 py-2 text-sm font-medium hover:opacity-75 transition">Cancelar</a>
                <button type="submit" class="whitespace-nowrap rounded-lg bg-primary border border-primary px-4 py-2 text-center text-sm font-medium tracking-wide text-on-primary transition hover:opacity-75 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary active:opacity-100 active:outline-offset-0 disabled:cursor-not-allowed disabled:opacity-75 dark:border-primary-dark dark:bg-primary-dark dark:text-on-primary-dark dark:focus-visible:outline-primary-dark flex items-center gap-2">Actualizar</button>
            </div>
        </form>
    </div>
</x-layouts.app>