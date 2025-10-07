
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
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">Registrar vehículo</h1>
            <p class="text-gray-600 dark:text-gray-400">Completa los datos de tu vehículo para poder solicitar servicios</p>
        </div>

        <!-- Formulario -->
        <form method="POST" action="{{ route('user.vehicles.store') }}" class="space-y-6">
            @csrf
            
            <!-- Grid de 2 columnas para marca y modelo -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Marca -->
                <div class="flex w-full flex-col gap-1 text-gray-700 dark:text-gray-300">
                    <label for="brand" class="w-fit pl-0.5 text-sm font-medium">
                        Marca del vehículo
                        <span class="text-red-500">*</span>
                    </label>
                    <input 
                        type="text" 
                        id="brand"
                        name="brand" 
                        required
                        value="{{ old('brand') }}"
                        placeholder="Ej: Toyota, Honda, Ford..."
                        class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 placeholder-gray-500 focus:ring-2 focus:ring-purple-500 focus:border-purple-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400 dark:focus:ring-purple-400 dark:focus:border-purple-400">
                    @error('brand') 
                        <span class="text-red-500 text-sm">{{ $message }}</span> 
                    @enderror
                </div>

                <!-- Modelo -->
                <div class="flex w-full flex-col gap-1 text-gray-700 dark:text-gray-300">
                    <label for="model" class="w-fit pl-0.5 text-sm font-medium">
                        Modelo del vehículo
                        <span class="text-red-500">*</span>
                    </label>
                    <input 
                        type="text" 
                        id="model"
                        name="model" 
                        required
                        value="{{ old('model') }}"
                        placeholder="Ej: Corolla, Civic, Focus..."
                        class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 placeholder-gray-500 focus:ring-2 focus:ring-purple-500 focus:border-purple-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400 dark:focus:ring-purple-400 dark:focus:border-purple-400">
                    @error('model') 
                        <span class="text-red-500 text-sm">{{ $message }}</span> 
                    @enderror
                </div>
            </div>

            <!-- Grid de 2 columnas para año y placa -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Año -->
                <div class="flex w-full flex-col gap-1 text-gray-700 dark:text-gray-300">
                    <label for="year" class="w-fit pl-0.5 text-sm font-medium">
                        Año del vehículo
                        <span class="text-red-500">*</span>
                    </label>
                    <input 
                        type="number" 
                        id="year"
                        name="year" 
                        required
                        min="1900"
                        max="{{ date('Y') + 1 }}"
                        value="{{ old('year') }}"
                        placeholder="{{ date('Y') }}"
                        class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 placeholder-gray-500 focus:ring-2 focus:ring-purple-500 focus:border-purple-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400 dark:focus:ring-purple-400 dark:focus:border-purple-400">
                    @error('year') 
                        <span class="text-red-500 text-sm">{{ $message }}</span> 
                    @enderror
                </div>

                <!-- Placa -->
                <div class="flex w-full flex-col gap-1 text-gray-700 dark:text-gray-300">
                    <label for="license_plate" class="w-fit pl-0.5 text-sm font-medium">
                        Placa del vehículo
                        <span class="text-red-500">*</span>
                    </label>
                    <input 
                        type="text" 
                        id="license_plate"
                        name="license_plate" 
                        required
                        value="{{ old('license_plate') }}"
                        placeholder="Ej: ABC-123"
                        class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 placeholder-gray-500 focus:ring-2 focus:ring-purple-500 focus:border-purple-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400 dark:focus:ring-purple-400 dark:focus:border-purple-400">
                    @error('license_plate') 
                        <span class="text-red-500 text-sm">{{ $message }}</span> 
                    @enderror
                </div>
            </div>

            <!-- Observaciones -->
            <div class="flex w-full flex-col gap-1 text-gray-700 dark:text-gray-300">
                <label for="observations" class="w-fit pl-0.5 text-sm font-medium">
                    Observaciones adicionales
                </label>
                <textarea 
                    id="observations"
                    name="observations"
                    rows="3"
                    placeholder="Información adicional sobre el vehículo (color, características especiales, etc.)"
                    class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 placeholder-gray-500 focus:ring-2 focus:ring-purple-500 focus:border-purple-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400 dark:focus:ring-purple-400 dark:focus:border-purple-400">{{ old('observations') }}</textarea>
                @error('observations') 
                    <span class="text-red-500 text-sm">{{ $message }}</span> 
                @enderror
                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                    Campo opcional - Agrega cualquier información adicional que consideres relevante
                </p>
            </div>

            <!-- Botones -->
            <div class="flex gap-4 pt-6">
                <!-- Botón Cancelar -->
                <a href="{{ route('user.vehicles') }}" 
                   class="whitespace-nowrap rounded-lg bg-red-500 border border-red-500 px-4 py-2 text-center text-sm font-medium tracking-wide text-white transition hover:bg-red-600 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-500 active:opacity-100 active:outline-offset-0 flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-4 h-4">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16ZM8.28 7.22a.75.75 0 0 0-1.06 1.06L8.94 10l-1.72 1.72a.75.75 0 1 0 1.06 1.06L10 11.06l1.72 1.72a.75.75 0 1 0 1.06-1.06L11.06 10l1.72-1.72a.75.75 0 0 0-1.06-1.06L10 8.94 8.28 7.22Z" clip-rule="evenodd" />
                    </svg>
                    Cancelar
                </a>
                
                <!-- Botón Guardar -->
                <button type="submit" 
                        class="whitespace-nowrap rounded-lg bg-primary border border-primary px-4 py-2 text-center text-sm font-medium tracking-wide text-on-primary transition hover:opacity-75 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary active:opacity-100 active:outline-offset-0 disabled:cursor-not-allowed disabled:opacity-75 dark:border-primary-dark dark:bg-primary-dark dark:text-on-primary-dark dark:focus-visible:outline-primary-dark flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-4 h-4">
                        <path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 0 1 .143 1.052l-8 10.5a.75.75 0 0 1-1.127.075l-4.5-4.5a.75.75 0 0 1 1.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 0 1 1.05-.143Z" clip-rule="evenodd" />
                    </svg>
                    Registrar vehículo
                </button>
            </div>
        </form>
    </div>
</x-layouts.app>