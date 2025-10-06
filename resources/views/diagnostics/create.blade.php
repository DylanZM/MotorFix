
<x-layouts.app>
    <div class="max-w-2xl mx-auto py-8">
        <h1 class="text-2xl font-bold mb-4">Registrar diagnóstico</h1>
        <form method="POST" action="{{ route('diagnostics.store') }}" class="space-y-6">
            @csrf
            <input type="hidden" name="service_id" value="{{ $service->id }}">
            <input type="hidden" name="mechanic_id" value="{{ auth()->id() }}">
            <div>
                <label class="block mb-1">Diagnóstico</label>
                <textarea name="diagnosis" required class="w-full rounded-lg border border-outline bg-surface-alt px-2 py-2 text-sm"></textarea>
            </div>
            <div>
                <label class="block mb-1">Costo estimado</label>
                <input type="number" name="estimated_cost" step="0.01" min="0" class="w-full rounded-lg border border-outline bg-surface-alt px-2 py-2 text-sm">
            </div>
            <div>
                <label class="block mb-1">Estado</label>
                <select name="status" class="w-full rounded-lg border border-outline bg-surface-alt px-2 py-2 text-sm">
                    <option value="En proceso">En proceso</option>
                    <option value="Resuelto">Resuelto</option>
                </select>
            </div>
            <div class="flex gap-4 pt-6">
                <a href="{{ url()->previous() }}" class="bg-red-500 border border-red-500 text-white rounded-lg px-4 py-2 text-sm font-medium hover:opacity-75 transition">Cancelar</a>
                <button type="submit" class="whitespace-nowrap rounded-lg bg-primary border border-primary px-4 py-2 text-center text-sm font-medium tracking-wide text-on-primary transition hover:opacity-75 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary active:opacity-100 active:outline-offset-0 disabled:cursor-not-allowed disabled:opacity-75 dark:border-primary-dark dark:bg-primary-dark dark:text-on-primary-dark dark:focus-visible:outline-primary-dark flex items-center gap-2">Guardar diagnóstico</button>
            </div>
        </form>
    </div>
</x-layouts.app>