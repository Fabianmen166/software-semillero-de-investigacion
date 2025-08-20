<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Crear Usuario') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded shadow">
                <form method="POST" action="{{ route('users.store') }}" class="space-y-6">
                    @csrf

                    <div>
                        <x-label for="name" value="Nombre" />
                        <x-input id="name" name="name" type="text" class="mt-1 block w-full" value="{{ old('name') }}" required />
                        @error('name')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <x-label for="email" value="Email" />
                        <x-input id="email" name="email" type="email" class="mt-1 block w-full" value="{{ old('email') }}" required />
                        @error('email')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <x-label for="role" value="Rol" />
                        <select id="role" name="role" class="mt-1 block w-full border-gray-300 rounded" required>
                            <option value="">Seleccione un rol</option>
                            @foreach ($roles as $r)
                                <option value="{{ $r }}" @selected(old('role')===$r)>{{ ucfirst($r) }}</option>
                            @endforeach
                        </select>
                        @error('role')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <x-label for="password" value="Contraseña" />
                            <x-input id="password" name="password" type="password" class="mt-1 block w-full" required />
                            @error('password')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <x-label for="password_confirmation" value="Confirmar contraseña" />
                            <x-input id="password_confirmation" name="password_confirmation" type="password" class="mt-1 block w-full" required />
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-3">
                        <a href="{{ route('users.index') }}" class="px-4 py-2 bg-gray-200 rounded">Cancelar</a>
                        <x-button>Crear</x-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
