
<div class="max-w-2xl mx-auto py-8">
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Editar Solicitud de Servicio</h1>
        <p class="text-gray-600 dark:text-gray-400 mt-2">Modifica los datos y guarda los cambios.</p>
    </div>

    <form wire:submit.prevent="update" class="space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="flex flex-col gap-1">
                <label for="user_id" class="text-sm">Cliente</label>
                <select wire:model="user_id" id="user_id"
                    class="w-full rounded-lg border border-gray-300 px-2 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                    <option value="">Selecciona un cliente</option>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                    @endforeach
                </select>
                @error('user_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
            <div class="flex flex-col gap-1">
                <label for="car_id" class="text-sm">Vehículo</label>
                <select wire:model="car_id" id="car_id"
                    class="w-full rounded-lg border border-gray-300 px-2 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                    <option value="">Selecciona un vehículo</option>
                    @foreach($cars as $car)
                        <option value="{{ $car->id }}">{{ $car->brand }} {{ $car->model }} ({{ $car->plate }})</option>
                    @endforeach
                </select>
                @error('car_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
        </div>
        <div class="flex flex-col gap-1">
            <label for="request_date" class="text-sm">Fecha de Solicitud</label>
            <input type="datetime-local" wire:model="request_date" id="request_date"
                class="w-full rounded-lg border border-gray-300 px-2 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white">
            @error('request_date') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>
        <div class="flex flex-col gap-1">
            <label for="status" class="text-sm">Estado</label>
            <select wire:model="status" id="status"
                class="w-full rounded-lg border border-gray-300 px-2 py-2 text-sm dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                <option value="Pendiente">Pendiente</option>
                <option value="En proceso">En proceso</option>
                <option value="Resuelto">Resuelto</option>
            </select>
            @error('status') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>
        <div class="flex gap-4 pt-6">
            <a href="{{ route('services.index') }}"
                class="px-6 py-2.5 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-600 dark:hover:bg-gray-600">
                Cancelar
            </a>
            <button type="submit"
                class="rounded-lg bg-primary border border-primary px-4 py-2 text-center text-sm font-medium text-white hover:bg-primary-dark transition-colors">
                Guardar cambios
            </button>
        </div>
    </form>
</div>