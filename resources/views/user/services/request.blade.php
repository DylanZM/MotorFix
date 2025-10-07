
<x-layouts.app>
    <div class="max-w-2xl mx-auto py-8">
        <!-- Mensajes de éxito/error -->
        @if (session()->has('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg dark:bg-green-900/30 dark:border-green-600 dark:text-green-300 mb-6">
                {{ session('success') }}
            </div>
        @endif

        @if (session()->has('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg dark:bg-red-900/30 dark:border-red-600 dark:text-red-300 mb-6">
                {{ session('error') }}
            </div>
        @endif

        <!-- Header con más separación -->
        <div class="mb-8">
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">Solicitar servicio</h1>
            <p class="text-gray-600 dark:text-gray-400">Describe el problema de tu vehículo para solicitar un servicio técnico</p>
        </div>

        <!-- Formulario -->
        <form method="POST" action="{{ route('user.services.store') }}" class="space-y-6">
            @csrf
            
            <!-- Selección de vehículo -->
            <div class="flex w-full flex-col gap-1 text-gray-700 dark:text-gray-300">
                <label for="car_id" class="w-fit pl-0.5 text-sm font-medium">
                    Selecciona tu vehículo
                    <span class="text-red-500">*</span>
                </label>
                <select name="car_id" id="car_id" required
                    class="w-full appearance-none rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 focus:ring-2 focus:ring-purple-500 focus:border-purple-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:ring-purple-400 dark:focus:border-purple-400">
                    <option value="">-- Selecciona un vehículo --</option>
                    @forelse($cars as $car)
                        <option value="{{ $car->id }}" {{ old('car_id') == $car->id ? 'selected' : '' }}>
                            {{ $car->brand }} {{ $car->model }} ({{ $car->license_plate }})
                        </option>
                    @empty
                        <option value="" disabled>No tienes vehículos registrados</option>
                    @endforelse
                </select>
                @error('car_id') 
                    <span class="text-red-500 text-sm">{{ $message }}</span> 
                @enderror
                
                @if($cars->isEmpty())
                    <div class="mt-2 p-3 bg-yellow-100 border border-yellow-400 text-yellow-700 rounded-lg dark:bg-yellow-900/30 dark:border-yellow-600 dark:text-yellow-300">
                        <p class="text-sm">No tienes vehículos registrados. 
                            <a href="{{ route('user.vehicles.create') }}" class="font-medium underline hover:no-underline">
                                Registra tu primer vehículo aquí
                            </a>
                        </p>
                    </div>
                @endif
            </div>

            <!-- Descripción de problemas -->
            <div class="flex w-full flex-col gap-1 text-gray-700 dark:text-gray-300">
                <label for="problems" class="w-fit pl-0.5 text-sm font-medium">
                    Describe los problemas del vehículo
                    <span class="text-red-500">*</span>
                </label>
                <textarea 
                    name="problems" 
                    id="problems" 
                    required
                    rows="5"
                    placeholder="Describe detalladamente los problemas que presenta tu vehículo (ruidos extraños, fallas en el motor, problemas eléctricos, etc.)"
                    class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 placeholder-gray-500 focus:ring-2 focus:ring-purple-500 focus:border-purple-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400 dark:focus:ring-purple-400 dark:focus:border-purple-400">{{ old('problems') }}</textarea>
                @error('problems') 
                    <span class="text-red-500 text-sm">{{ $message }}</span> 
                @enderror
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                    Proporciona la mayor cantidad de detalles posible para que nuestros mecánicos puedan prepararse mejor
                </p>
            </div>

            <!-- Botones -->
            <div class="flex gap-4 pt-6">
                <!-- Botón Cancelar -->
                <a href="{{ route('user.dashboard') }}" 
                   class="whitespace-nowrap rounded-lg bg-red-500 border border-red-500 px-4 py-2 text-center text-sm font-medium tracking-wide text-white transition hover:bg-red-600 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-500 active:opacity-100 active:outline-offset-0 flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-4 h-4">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16ZM8.28 7.22a.75.75 0 0 0-1.06 1.06L8.94 10l-1.72 1.72a.75.75 0 1 0 1.06 1.06L10 11.06l1.72 1.72a.75.75 0 1 0 1.06-1.06L11.06 10l1.72-1.72a.75.75 0 0 0-1.06-1.06L10 8.94 8.28 7.22Z" clip-rule="evenodd" />
                    </svg>
                    Cancelar
                </a>
                
                <!-- Botón Solicitar -->
                <button type="submit" 
                        class="whitespace-nowrap rounded-lg bg-primary border border-primary px-4 py-2 text-center text-sm font-medium tracking-wide text-on-primary transition hover:opacity-75 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary active:opacity-100 active:outline-offset-0 disabled:cursor-not-allowed disabled:opacity-75 dark:border-primary-dark dark:bg-primary-dark dark:text-on-primary-dark dark:focus-visible:outline-primary-dark flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-4 h-4">
                        <path d="M10.75 4.75a.75.75 0 0 0-1.5 0v4.5h-4.5a.75.75 0 0 0 0 1.5h4.5v4.5a.75.75 0 0 0 1.5 0v-4.5h4.5a.75.75 0 0 0 0-1.5h-4.5v-4.5Z" />
                    </svg>
                    Solicitar servicio
                </button>
            </div>
        </form>
    </div>
</x-layouts.app>