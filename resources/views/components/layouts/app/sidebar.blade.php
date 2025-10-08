<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="dark">
    <head>
        @include('partials.head')
    </head>
    <body class="min-h-screen bg-white dark:bg-zinc-800">
        <flux:sidebar sticky stashable class="border-e border-zinc-200 bg-zinc-50 dark:border-zinc-700 dark:bg-zinc-900">
            <flux:sidebar.toggle class="lg:hidden" icon="x-mark" />

            <!-- Logo de MotorFix con texto -->
            <div class="flex items-center justify-center p-4 mb-4 border-b border-zinc-200 dark:border-zinc-700">
                <a href="{{ auth()->user()->role === 'admin' ? route('dashboard') : (auth()->user()->role === 'mechanic' ? route('mechanic.dashboard') : route('user.dashboard')) }}" 
                   class="flex items-center space-x-3 rtl:space-x-reverse hover:opacity-80 transition-opacity" 
                   wire:navigate>
                    <div class="flex-shrink-0">
                        <x-app-logo />
                    </div>
                    <div class="flex flex-col">
                        <span class="text-xl font-bold text-gray-900 dark:text-white">MotorFix</span>
                        <span class="text-xs text-gray-500 dark:text-gray-400">Sistema de Gestión</span>
                    </div>
                </a>
            </div>

            <flux:navlist variant="outline">
                <flux:navlist.group :heading="__('Platform')" class="grid">
                    {{-- Dashboard para todos, cambia la ruta y el icono según el rol --}}
                    <!-- <flux:navlist.item
                        icon="home"
                        :href="auth()->user()->role === 'admin' ? route('dashboard') : (auth()->user()->role === 'mechanic' ? route('mechanic.dashboard') : route('user.dashboard'))"
                        :current="request()->routeIs('dashboard') || request()->routeIs('user.dashboard') || request()->routeIs('mechanic.dashboard')"
                        wire:navigate>
                        Inicio
                    </flux:navlist.item> -->
                    
                    {{-- Opciones solo para admin --}}
                    @if(auth()->user()->role === 'admin')
                        <flux:navlist.item icon="users" :href="route('users.index')" :current="request()->routeIs('users.*')" wire:navigate>
                            {{ __('Usuarios') }}
                        </flux:navlist.item>
                        <flux:navlist.item icon="clipboard-document-check" :href="route('admin.diagnostics')" :current="request()->routeIs('admin.diagnostics')" wire:navigate>
                            {{ __('Diagnósticos') }}
                        </flux:navlist.item>
                        <flux:navlist.item icon="cog-6-tooth" :href="route('services.index')" :current="request()->routeIs('services.*')" wire:navigate>
                            {{ __('Servicios') }}
                        </flux:navlist.item>
                        {{-- Agrega más opciones de admin aquí si lo necesitas --}}
                    @endif

                    {{-- Opciones solo para mecánico --}}
                    @if(auth()->user()->role === 'mechanic')
                        <flux:navlist.item icon="cog-6-tooth" :href="route('mechanic.services')" :current="request()->routeIs('mechanic.services')" wire:navigate>
                            Servicios asignados
                        </flux:navlist.item>
                        <flux:navlist.item icon="clipboard-document-check" :href="route('mechanic.diagnostics')" :current="request()->routeIs('mechanic.diagnostics')" wire:navigate>
                            Mis diagnósticos
                        </flux:navlist.item>
                    @endif

                    {{-- Opciones solo para usuario --}}
                    @if(auth()->user()->role === 'user')
                        <flux:navlist.item icon="clipboard-document-check" :href="route('diagnostics.user')" :current="request()->routeIs('diagnostics.*')" wire:navigate>
                            Mis diagnósticos
                        </flux:navlist.item>
                        <flux:navlist.item icon="truck" :href="route('user.vehicles')" :current="request()->routeIs('user.vehicles*')" wire:navigate>
                            Mis vehículos
                        </flux:navlist.item>
                        <flux:navlist.item icon="cog-6-tooth" :href="route('user.services.request')" :current="request()->routeIs('user.services.*')" wire:navigate>
                            Solicitar servicio
                        </flux:navlist.item>
                    @endif
                </flux:navlist.group>
            </flux:navlist>

            <flux:spacer />

            <!-- Desktop User Menu -->
            <flux:dropdown class="hidden lg:block" position="bottom" align="start">
                <flux:profile
                    :name="auth()->user()->name"
                    :initials="auth()->user()->initials()"
                    icon:trailing="chevrons-up-down"
                    data-test="sidebar-menu-button"
                />

                <flux:menu class="w-[220px]">
                    <flux:menu.radio.group>
                        <div class="p-0 text-sm font-normal">
                            <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                                <span class="relative flex h-8 w-8 shrink-0 overflow-hidden rounded-lg">
                                    <span
                                        class="flex h-full w-full items-center justify-center rounded-lg bg-neutral-200 text-black dark:bg-neutral-700 dark:text-white"
                                    >
                                        {{ auth()->user()->initials() }}
                                    </span>
                                </span>

                                <div class="grid flex-1 text-start text-sm leading-tight">
                                    <span class="truncate font-semibold">{{ auth()->user()->name }}</span>
                                    <span class="truncate text-xs">{{ auth()->user()->email }}</span>
                                </div>
                            </div>
                        </div>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <flux:menu.radio.group>
                        <flux:menu.item :href="route('profile.edit')" icon="cog" wire:navigate>{{ __('Settings') }}</flux:menu.item>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle" class="w-full" data-test="logout-button">
                            {{ __('Log Out') }}
                        </flux:menu.item>
                    </form>
                </flux:menu>
            </flux:dropdown>
        </flux:sidebar>

        <!-- Mobile User Menu -->
        <flux:header class="lg:hidden">
            <flux:sidebar.toggle class="lg:hidden" icon="bars-2" inset="left" />

            <flux:spacer />

            <flux:dropdown position="top" align="end">
                <flux:profile
                    :initials="auth()->user()->initials()"
                    icon-trailing="chevron-down"
                />

                <flux:menu>
                    <flux:menu.radio.group>
                        <div class="p-0 text-sm font-normal">
                            <div class="flex items-center gap-2 px-1 py-1.5 text-start text-sm">
                                <span class="relative flex h-8 w-8 shrink-0 overflow-hidden rounded-lg">
                                    <span
                                        class="flex h-full w-full items-center justify-center rounded-lg bg-neutral-200 text-black dark:bg-neutral-700 dark:text-white"
                                    >
                                        {{ auth()->user()->initials() }}
                                    </span>
                                </span>

                                <div class="grid flex-1 text-start text-sm leading-tight">
                                    <span class="truncate font-semibold">{{ auth()->user()->name }}</span>
                                    <span class="truncate text-xs">{{ auth()->user()->email }}</span>
                                </div>
                            </div>
                        </div>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <flux:menu.radio.group>
                        <flux:menu.item :href="route('profile.edit')" icon="cog" wire:navigate>{{ __('Settings') }}</flux:menu.item>
                    </flux:menu.radio.group>

                    <flux:menu.separator />

                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                        @csrf
                        <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle" class="w-full" data-test="logout-button">
                            {{ __('Log Out') }}
                        </flux:menu.item>
                    </form>
                </flux:menu>
            </flux:dropdown>
        </flux:header>

        {{ $slot }}

        @fluxScripts
    </body>
</html>