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
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">Editar diagnóstico</h1>
            <p class="text-gray-600 dark:text-gray-400">Modifica los datos del diagnóstico del servicio</p>
        </div>

        <!-- Formulario -->
        <form method="POST" action="{{ route('diagnostics.update', $diagnostic->id) }}" class="space-y-6">
            @csrf
            @method('PUT')
            
            <!-- Diagnóstico -->
            <div class="flex w-full flex-col gap-1 text-gray-700 dark:text-gray-300">
                <label for="diagnosis" class="w-fit pl-0.5 text-sm font-medium">
                    Diagnóstico detallado
                    <span class="text-red-500">*</span>
                </label>
                <textarea 
                    id="diagnosis"
                    name="diagnosis" 
                    required 
                    rows="4"
                    placeholder="Describe el diagnóstico del vehículo..."
                    class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 placeholder-gray-500 focus:ring-2 focus:ring-purple-500 focus:border-purple-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400 dark:focus:ring-purple-400 dark:focus:border-purple-400">{{ old('diagnosis', $diagnostic->diagnosis) }}</textarea>
                @error('diagnosis') 
                    <span class="text-red-500 text-sm">{{ $message }}</span> 
                @enderror
            </div>

            <!-- Grid de 2 columnas para costo y estado -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Costo estimado -->
                <div class="flex w-full flex-col gap-1 text-gray-700 dark:text-gray-300">
                    <label for="estimated_cost" class="w-fit pl-0.5 text-sm font-medium">
                        Costo estimado (USD)
                    </label>
                    <input 
                        type="number" 
                        id="estimated_cost"
                        name="estimated_cost" 
                        step="0.01" 
                        min="0" 
                        value="{{ old('estimated_cost', $diagnostic->estimated_cost) }}"
                        placeholder="0.00"
                        class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 placeholder-gray-500 focus:ring-2 focus:ring-purple-500 focus:border-purple-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder-gray-400 dark:focus:ring-purple-400 dark:focus:border-purple-400">
                    @error('estimated_cost') 
                        <span class="text-red-500 text-sm">{{ $message }}</span> 
                    @enderror
                </div>

                <!-- Estado -->
                <div class="flex w-full flex-col gap-1 text-gray-700 dark:text-gray-300">
                    <label for="status" class="w-fit pl-0.5 text-sm font-medium">
                        Estado del diagnóstico
                    </label>
                    <select 
                        id="status"
                        name="status" 
                        class="w-full appearance-none rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 focus:ring-2 focus:ring-purple-500 focus:border-purple-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:ring-purple-400 dark:focus:border-purple-400">
                        <option value="En proceso" {{ old('status', $diagnostic->status) == 'En proceso' ? 'selected' : '' }}>En proceso</option>
                        <option value="Resuelto" {{ old('status', $diagnostic->status) == 'Resuelto' ? 'selected' : '' }}>Resuelto</option>
                    </select>
                    @error('status') 
                        <span class="text-red-500 text-sm">{{ $message }}</span> 
                    @enderror
                </div>
            </div>

            <!-- Botones -->
            <div class="flex gap-4 pt-6">
                <!-- Botón Cancelar -->
                <a href="{{ url()->previous() }}" 
                   class="whitespace-nowrap rounded-lg bg-red-500 border border-red-500 px-4 py-2 text-center text-sm font-medium tracking-wide text-white transition hover:bg-red-600 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-500 active:opacity-100 active:outline-offset-0 flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-4 h-4">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 1 0 0-16 8 8 0 0 0 0 16ZM8.28 7.22a.75.75 0 0 0-1.06 1.06L8.94 10l-1.72 1.72a.75.75 0 1 0 1.06 1.06L10 11.06l1.72 1.72a.75.75 0 1 0 1.06-1.06L11.06 10l1.72-1.72a.75.75 0 0 0-1.06-1.06L10 8.94 8.28 7.22Z" clip-rule="evenodd" />
                    </svg>
                    Cancelar
                </a>
                
                <!-- Botón Actualizar -->
                <button type="submit" 
                        class="whitespace-nowrap rounded-lg bg-primary border border-primary px-4 py-2 text-center text-sm font-medium tracking-wide text-on-primary transition hover:opacity-75 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary active:opacity-100 active:outline-offset-0 disabled:cursor-not-allowed disabled:opacity-75 dark:border-primary-dark dark:bg-primary-dark dark:text-on-primary-dark dark:focus-visible:outline-primary-dark flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-4 h-4">
                        <path d="m5.433 13.917 1.262-3.155A4 4 0 0 1 7.58 9.42l6.92-6.918a2.121 2.121 0 0 1 3 3l-6.919 6.918c-.383.383-.84.685-1.343.886l-3.154 1.262a.5.5 0 0 1-.65-.65Z" />
                        <path d="M3.5 5.75c0-.69.56-1.25 1.25-1.25H10A.75.75 0 0 0 10 3H4.75A2.75 2.75 0 0 0 2 5.75v9.5A2.75 2.75 0 0 0 4.75 18h9.5A2.75 2.75 0 0 0 17 15.25V10a.75.75 0 0 0-1.5 0v5.25c0 .69-.56 1.25-1.25 1.25h-9.5c-.69 0-1.25-.56-1.25-1.25v-9.5Z" />
                    </svg>
                    Actualizar diagnóstico
                </button>
            </div>
        </form>
    </div>
</x-layouts.app>