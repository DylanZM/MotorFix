<div class="space-y-6" x-data="{ showModal: false }">
    <!-- Header con botón de agregar -->
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Usuarios</h1>
            <p class="text-gray-600 dark:text-gray-400">Gestiona los usuarios del sistema</p>
        </div>
        <!-- Botón para ir al formulario de crear usuario -->
        <a href="{{ route('users.create') }}" 
           class="whitespace-nowrap rounded-lg bg-primary border border-primary px-4 py-2 text-center text-sm font-medium tracking-wide text-on-primary transition hover:opacity-75 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary active:opacity-100 active:outline-offset-0 disabled:cursor-not-allowed disabled:opacity-75 dark:border-primary-dark dark:bg-primary-dark dark:text-on-primary-dark dark:focus-visible:outline-primary-dark flex items-center gap-2" 
           role="button">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-5 h-5">
                <path d="M10.75 4.75a.75.75 0 0 0-1.5 0v4.5h-4.5a.75.75 0 0 0 0 1.5h4.5v4.5a.75.75 0 0 0 1.5 0v-4.5h4.5a.75.75 0 0 0 0-1.5h-4.5v-4.5Z"/>
            </svg>
            Agregar Usuario
        </a>
    </div>

    <!-- Filtros superiores -->
    <div class="flex flex-col md:flex-row gap-4 items-end">
        <!-- Búsqueda -->
        <div class="flex-1">
            <label for="search" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                Buscar usuarios
            </label>
            <input type="text" 
                   wire:model.live="search"
                   id="search"
                   placeholder="Buscar por nombre o email..."
                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-purple-500 focus:border-purple-500 dark:border-gray-300 dark:bg-gray-700 dark:text-white">
        </div>

        <!-- Filtro por rol -->
        <div class="relative flex w-full max-w-xs flex-col gap-1 text-gray-600 dark:text-gray-100">
            <label for="roleFilter" class="w-fit pl-0.5 text-sm">Filtrar por rol</label>
            <select id="roleFilter" 
                    name="roleFilter" 
                    wire:model.live="roleFilter"
                    class="w-full appearance-none rounded-lg border border-gray-300 px-4 py-2 text-sm text-gray-900 focus:ring-2 focus:ring-purple-500 focus:border-purple-500 dark:border-gray-300 dark:bg-gray-700 dark:text-gray-100">
                <option value="">Todos los roles</option>
                <option value="admin">Administrador</option>
                <option value="mechanic">Mecánico</option>
                <option value="user">Cliente</option>
            </select>
        </div>
    </div>

    <!-- Tabla de usuarios -->
    <div class="overflow-hidden w-full overflow-x-auto rounded-lg border border-gray-300 dark:border-gray-300">
        <table class="w-full text-left text-sm text-gray-900 dark:text-gray-100">
            <thead class="border-b border-gray-300 bg-gray-100 text-sm font-semibold text-gray-900 dark:border-gray-300 dark:bg-gray-700 dark:text-gray-100">
                <tr>
                    <th scope="col" class="p-4">ID</th>
                    <th scope="col" class="p-4">Nombre</th>
                    <th scope="col" class="p-4">Email</th>
                    <th scope="col" class="p-4">Rol</th>
                    <th scope="col" class="p-4">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-300 dark:divide-gray-600">
                @forelse($users as $user)
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                        <td class="p-4">{{ $user->id }}</td>
                        <td class="p-4">{{ $user->name }}</td>
                        <td class="p-4">{{ $user->email }}</td>
                        <td class="p-4">
                            @if(($user->role ?? 'user') === 'admin') Administrador
                            @elseif(($user->role ?? 'user') === 'mechanic') Mecánico
                            @else Cliente @endif
                        </td>
                        <td class="p-4">
                            <button type="button" class="whitespace-nowrap rounded-lg bg-transparent p-0.5 font-semibold text-purple-600 hover:opacity-75 focus-visible:outline-2 focus-visible:outline-offset-2 active:opacity-100 active:outline-offset-0 dark:text-purple-400">
                                Edit
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="p-8 text-center text-gray-500 dark:text-gray-400">
                            No hay usuarios registrados.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Paginación -->
    @if($users->hasPages())
        <div class="mt-6">
            {{ $users->links() }}
        </div>
    @endif
</div>