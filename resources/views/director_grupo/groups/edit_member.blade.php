<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editar integrante') }} — {{ $group->name }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="p-6">
                    <div class="mb-4">
                        <a href="{{ route('director_grupo.groups.members', $group) }}" class="text-sm text-gray-600 hover:text-gray-800">&larr; Volver a integrantes</a>
                    </div>

                    <div class="mb-4">
                        <div class="text-gray-700"><span class="font-semibold">Aprendiz:</span> {{ optional($member->user)->name }} ({{ optional($member->user)->email }})</div>
                    </div>

                    <form action="{{ route('director_grupo.groups.members.update', [$group, $member]) }}" method="POST" class="space-y-4">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm text-gray-600 mb-1">Nombre</label>
                                <input type="text" name="name" value="{{ old('name', optional($member->user)->name) }}" class="w-full border-gray-300 rounded" />
                                @error('name')
                                    <div class="text-sm text-red-600 mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                            <div>
                                <label class="block text-sm text-gray-600 mb-1">Email</label>
                                <input type="email" name="email" value="{{ old('email', optional($member->user)->email) }}" class="w-full border-gray-300 rounded" />
                                @error('email')
                                    <div class="text-sm text-red-600 mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="flex items-center gap-3">
                            <button class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">Guardar</button>
                            <a href="{{ route('director_grupo.groups.members', $group) }}" class="px-4 py-2 text-gray-700 hover:text-gray-900">Cancelar</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
