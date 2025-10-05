
<div class="max-w-2xl mx-auto py-8">
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Editar Usuario</h1>
        <p class="text-gray-600 dark:text-gray-400 mt-2">Modifica los datos del usuario y guarda los cambios.</p>
    </div>

    <form wire:submit.prevent="updateUser" class="space-y-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="flex flex-col gap-1">
                <label for="name" class="text-sm">Nombre completo</label>
                <input type="text" wire:model="name" id="name"
                    class="w-full rounded-lg border border-gray-300 px-2 py-2 text-sm focus:ring-2 focus:ring-primary focus:border-primary dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                    placeholder="Nombre completo">
                @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
            <div class="flex flex-col gap-1">
                <label for="email" class="text-sm">Correo electrónico</label>
                <input type="email" wire:model="email" id="email"
                    class="w-full rounded-lg border border-gray-300 px-2 py-2 text-sm focus:ring-2 focus:ring-primary focus:border-primary dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                    placeholder="Correo electrónico">
                @error('email') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
        </div>
        <div class="flex flex-col gap-1 max-w-xs">
            <label for="role" class="text-sm">Rol</label>
            <select wire:model="role" id="role"
                class="w-full rounded-lg border border-gray-300 px-2 py-2 text-sm focus:ring-2 focus:ring-primary focus:border-primary dark:border-gray-600 dark:bg-gray-700 dark:text-white">
                <option value="user">Cliente</option>
                <option value="mechanic">Mecánico</option>
                <option value="admin">Administrador</option>
            </select>
            @error('role') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>
        <div class="flex gap-4 pt-6">
            <a href="{{ route('users.index') }}"
                class="whitespace-nowrap rounded-lg bg-red-500 border border-red-500 px-4 py-2 text-center text-sm font-medium tracking-wide text-on-primary text-white transition hover:opacity-75 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary active:opacity-100 active:outline-offset-0 disabled:cursor-not-allowed disabled:opacity-75 dark:border-red-500 dark:bg-red-500 dark:text-on-primary-dark dark:focus-visible:outline-primary-dark flex items-center gap-2">
                Cancelar
            </a>
            <button type="submit"
                class="whitespace-nowrap rounded-lg bg-primary border border-primary px-4 py-2 text-center text-sm font-medium tracking-wide text-on-primary transition hover:opacity-75 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary active:opacity-100 active:outline-offset-0 disabled:cursor-not-allowed disabled:opacity-75 dark:border-primary-dark dark:bg-primary-dark dark:text-on-primary-dark dark:focus-visible:outline-primary-dark flex items-center gap-2">
                Guardar cambios
            </button>
        </div>
    </form>
</div>