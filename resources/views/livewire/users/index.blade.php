
<div class="space-y-6">
    <!-- Mensajes de éxito/error -->
    @if (session()->has('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg dark:bg-green-900/30 dark:border-green-600 dark:text-green-300">
            {{ session('success') }}
        </div>
    @endif

    @if (session()->has('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg dark:bg-red-900/30 dark:border-red-600 dark:text-red-300">
            {{ session('error') }}
        </div>
    @endif

    <!-- Header con botón de agregar -->
    <div class="flex justify-between items-center">
        <div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white mb-4">Usuarios</h1>
            <p class="text-gray-600 dark:text-gray-400">Gestiona los usuarios del sistema</p>
        </div>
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
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                @if(($user->role ?? 'user') === 'admin') bg-purple-100 text-purple-800 dark:bg-purple-900/30 dark:text-purple-300
                                @elseif(($user->role ?? 'user') === 'mechanic') bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300
                                @else bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300 @endif">
                                @if(($user->role ?? 'user') === 'admin') Administrador
                                @elseif(($user->role ?? 'user') === 'mechanic') Mecánico
                                @else Cliente @endif
                            </span>
                        </td>
                        <td class="p-4">
                            <div class="flex gap-2">
                                <!-- Botón Editar -->
                                <button type="button" 
                                        wire:click="editUser({{ $user->id }})"
                                        class="whitespace-nowrap rounded-lg bg-primary border border-primary px-3 py-2 text-center text-sm font-medium tracking-wide text-on-primary transition hover:opacity-75 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary active:opacity-100 active:outline-offset-0 disabled:cursor-not-allowed disabled:opacity-75 dark:border-primary-dark dark:bg-primary-dark dark:text-on-primary-dark dark:focus-visible:outline-primary-dark flex items-center gap-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-4 h-4">
                                        <path d="m5.433 13.917 1.262-3.155A4 4 0 0 1 7.58 9.42l6.92-6.918a2.121 2.121 0 0 1 3 3l-6.919 6.918c-.383.383-.84.685-1.343.886l-3.154 1.262a.5.5 0 0 1-.65-.65Z" />
                                        <path d="M3.5 5.75c0-.69.56-1.25 1.25-1.25H10A.75.75 0 0 0 10 3H4.75A2.75 2.75 0 0 0 2 5.75v9.5A2.75 2.75 0 0 0 4.75 18h9.5A2.75 2.75 0 0 0 17 15.25V10a.75.75 0 0 0-1.5 0v5.25c0 .69-.56 1.25-1.25 1.25h-9.5c-.69 0-1.25-.56-1.25-1.25v-9.5Z" />
                                    </svg>
                                    Editar
                                </button>
                                <!-- Botón Eliminar con modal personalizado -->
                                <button 
                                    x-data 
                                    x-on:click="$dispatch('open-delete-modal', { userId: {{ $user->id }}, userName: '{{ $user->name }}' })"
                                    type="button"
                                    @if($user->id === auth()->id()) disabled title="No puedes eliminarte a ti mismo" @endif
                                    class="whitespace-nowrap rounded-lg bg-red-500 border border-red-500 px-3 py-2 text-center text-sm font-medium tracking-wide text-white transition hover:opacity-75 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-500 active:opacity-100 active:outline-offset-0 disabled:cursor-not-allowed disabled:opacity-75 dark:border-red-500 dark:bg-red-500 dark:text-white dark:focus-visible:outline-red-500 flex items-center gap-1 @if($user->id === auth()->id()) opacity-50 cursor-not-allowed @endif">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-4 h-4">
                                        <path fill-rule="evenodd" d="M8.75 1A2.75 2.75 0 0 0 6 3.75v.443c-.795.077-1.584.176-2.365.298a.75.75 0 1 0 .23 1.482l.149-.022.841 10.518A2.75 2.75 0 0 0 7.596 19h4.807a2.75 2.75 0 0 0 2.742-2.53l.841-10.52.149.023a.75.75 0 0 0 .23-1.482A41.03 41.03 0 0 0 14 4.193V3.75A2.75 2.75 0 0 0 11.25 1h-2.5ZM10 4c.84 0 1.673.025 2.5.075V3.75c0-.69-.56-1.25-1.25-1.25h-2.5c-.69 0-1.25.56-1.25 1.25v.325C8.327 4.025 9.16 4 10 4ZM8.58 7.72a.75.75 0 0 0-1.5.06l.3 7.5a.75.75 0 1 0 1.5-.06l-.3-7.5Zm4.34.06a.75.75 0 1 0-1.5-.06l-.3 7.5a.75.75 0 1 0 1.5.06l.3-7.5Z" clip-rule="evenodd" />
                                    </svg>
                                    Eliminar
                                </button>
                            </div>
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

    @if($users->hasPages())
        <div class="mt-6">
            {{ $users->links() }}
        </div>
    @endif

    <!-- Modal de confirmación para eliminar usuario -->
    <div 
        x-data="{
            modalIsOpen: false,
            userId: null,
            userName: '',
            open(e) {
                this.userId = e.detail.userId;
                this.userName = e.detail.userName;
                this.modalIsOpen = true;
            },
            close() {
                this.modalIsOpen = false;
                this.userId = null;
                this.userName = '';
            }
        }"
        x-on:open-delete-modal.window="open($event)"
    >
        <div x-cloak x-show="modalIsOpen" x-transition.opacity.duration.200ms x-trap.inert.noscroll="modalIsOpen" x-on:keydown.esc.window="close()" x-on:click.self="close()" class="fixed inset-0 z-30 flex items-end justify-center bg-black/20 p-4 pb-8 backdrop-blur-md sm:items-center lg:p-8" role="dialog" aria-modal="true" aria-labelledby="deleteUserModalTitle">
            <!-- Modal Dialog -->
            <div x-show="modalIsOpen" x-transition:enter="transition ease-out duration-200 delay-100 motion-reduce:transition-opacity" x-transition:enter-start="opacity-0 scale-50" x-transition:enter-end="opacity-100 scale-100" class="flex max-w-lg flex-col gap-4 overflow-hidden rounded-lg border border-red-500 bg-white text-gray-900 dark:border-red-500 dark:bg-gray-800 dark:text-white">
                <!-- Dialog Header -->
                <div class="flex items-center justify-between border-b border-red-500 bg-red-50/60 p-4 dark:border-red-500 dark:bg-red-900/20">
                    <h3 id="deleteUserModalTitle" class="font-semibold tracking-wide text-red-700 dark:text-red-300 flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 text-red-600 dark:text-red-400">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                        </svg>
                        Confirmar eliminación
                    </h3>
                    <button x-on:click="close()" aria-label="close modal">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" aria-hidden="true" stroke="currentColor" fill="none" stroke-width="1.4" class="w-5 h-5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
                <!-- Dialog Body -->
                <div class="px-4 py-8">
                    <p>¿Estás seguro de que quieres eliminar al usuario <strong x-text="userName"></strong>?<br>
                    Esta acción no se puede deshacer.</p>
                </div>
                <!-- Dialog Footer -->
                <div class="flex flex-col-reverse justify-between gap-2 border-t border-red-500 bg-red-50/60 p-4 dark:border-red-500 dark:bg-red-900/20 sm:flex-row sm:items-center md:justify-end">
                    <button x-on:click="close()" type="button" class="whitespace-nowrap rounded-lg px-4 py-2 text-center text-sm font-medium tracking-wide text-gray-700 border border-gray-300 bg-white transition hover:opacity-75 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary active:opacity-100 active:outline-offset-0 dark:text-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:focus-visible:outline-primary-dark">Cancelar</button>
                    <button 
                        x-on:click="
                            $wire.deleteUser(userId);
                            close();
                        " 
                        type="button" 
                        class="whitespace-nowrap rounded-lg bg-red-500 border border-red-500 px-4 py-2 text-center text-sm font-medium tracking-wide text-white transition hover:bg-red-600 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-red-500 active:opacity-100 active:outline-offset-0 dark:bg-red-500 dark:text-white dark:focus-visible:outline-red-500">
                        Eliminar
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>