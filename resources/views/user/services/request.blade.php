
<x-layouts.app>
    <div class="max-w-2xl mx-auto py-8">
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">Solicitar servicio</h1>
        <form method="POST" action="{{ route('user.services.store') }}" class="space-y-6">
            @csrf
            <div class="flex flex-col gap-1">
                <label for="car_id" class="text-sm">Selecciona tu vehículo</label>
                <select name="car_id" id="car_id" required
                    class="w-full rounded-lg border border-outline bg-surface-alt px-2 py-2 text-sm focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary disabled:cursor-not-allowed disabled:opacity-75 dark:border-outline-dark dark:bg-surface-dark-alt/50 dark:focus-visible:outline-primary-dark">
                    @foreach($cars as $car)
                        <option value="{{ $car->id }}">{{ $car->brand }} {{ $car->model }} ({{ $car->license_plate }})</option>
                    @endforeach
                </select>
            </div>
            <div class="flex flex-col gap-1">
                <label for="problems" class="text-sm">Problemas del vehículo</label>
                <textarea name="problems" id="problems" required
                    class="w-full rounded-lg border border-outline bg-surface-alt px-2 py-2 text-sm focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary disabled:cursor-not-allowed disabled:opacity-75 dark:border-outline-dark dark:bg-surface-dark-alt/50 dark:focus-visible:outline-primary-dark"
                    rows="4"></textarea>
            </div>
            <div class="flex gap-4 pt-6">
                <a href="{{ route('user.dashboard') }}"
                   class="bg-red-500 border border-red-500 text-white rounded-xl px-4 py-2 text-sm font-medium hover:opacity-75 transition">Cancelar</a>
                <button type="submit"
                        class="whitespace-nowrap rounded-lg bg-primary border border-primary px-4 py-2 text-center text-sm font-medium tracking-wide text-on-primary transition hover:opacity-75 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary active:opacity-100 active:outline-offset-0 disabled:cursor-not-allowed disabled:opacity-75 dark:border-primary-dark dark:bg-primary-dark dark:text-on-primary-dark dark:focus-visible:outline-primary-dark flex items-center gap-2">Solicitar servicio</button>
            </div>
        </form>
    </div>
</x-layouts.app>