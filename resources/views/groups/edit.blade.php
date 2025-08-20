<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editar Semillero') }} — {{ $group->name }}
        </h2>
    </x-slot>

    <div class="py-4">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <x-card title="Editar Semillero">
                <form method="POST" action="{{ route('groups.update', $group) }}" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <x-label for="name" value="Nombre" />
                        <x-input id="name" name="name" type="text" class="mt-1 block w-full" value="{{ old('name', $group->name) }}" required />
                        @error('name')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <x-label for="description" value="Descripción" />
                        <textarea id="description" name="description" class="mt-1 block w-full border-emerald-300 rounded">{{ old('description', $group->description) }}</textarea>
                        @error('description')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <x-label for="director_id" value="Director de Grupo (opcional)" />
                        <select id="director_id" name="director_id" class="mt-1 block w-full border-emerald-300 rounded">
                            <option value="">— Sin asignar —</option>
                            @foreach ($directores as $d)
                                <option value="{{ $d->id }}" @selected(old('director_id', $group->director_id) == $d->id)>{{ $d->name }}</option>
                            @endforeach
                        </select>
                        @error('director_id')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div x-data="{ openPicker: false, q: '', selectedCount: 0, updateCount() { this.selectedCount = $el.closest('form').querySelectorAll('input[name=\'apprentices[]\']:checked').length } }" x-init="updateCount()">
                        <div class="flex items-center justify-between">
                            <x-label value="Aprendices" />
                            <span class="text-sm text-gray-600">Seleccionados: <strong x-text="selectedCount"></strong></span>
                        </div>
                        <div class="mt-2">
                            <button type="button" class="px-4 py-2 bg-emerald-600 text-white rounded hover:bg-emerald-700" @click="openPicker = true">Seleccionar aprendices</button>
                        </div>
                        @error('apprentices')<p class="text-sm text-red-600 mt-2">{{ $message }}</p>@enderror
                        @error('apprentices.*')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror

                        <!-- Modal selector -->
                        <div x-cloak x-show="openPicker" class="fixed inset-0 z-50 flex items-center justify-center">
                            <div class="absolute inset-0 bg-black/40" @click="openPicker = false"></div>
                            <div class="relative bg-white rounded shadow-xl w-full max-w-2xl p-6 border border-emerald-200">
                                <div class="flex items-center justify-between mb-4">
                                    <h3 class="text-lg font-semibold text-emerald-900">Seleccionar aprendices</h3>
                                    <button type="button" class="text-gray-500 hover:text-gray-700" @click="openPicker = false">✕</button>
                                </div>
                                <div class="mb-3">
                                    <input type="text" x-model="q" placeholder="Buscar por nombre o email" class="w-full border-emerald-300 rounded" />
                                </div>
                                <div class="max-h-80 overflow-y-auto divide-y">
                                    @php($pre = collect(old('apprentices', $group->members->pluck('user_id')->all())))
                                    @foreach ($aprendices as $ap)
                                        <label class="flex items-center gap-3 p-2" x-data="{name: '{{ addslashes($ap->name) }}', email: '{{ addslashes($ap->email) }}'}" x-show="(name + ' ' + email).toLowerCase().includes(q.toLowerCase())">
                                            <input type="checkbox" name="apprentices[]" value="{{ $ap->id }}" @change="updateCount()" {{ $pre->contains($ap->id) ? 'checked' : '' }} />
                                            <span>{{ $ap->name }} <span class="text-gray-500 text-sm">({{ $ap->email }})</span></span>
                                        </label>
                                    @endforeach
                                </div>
                                <div class="mt-4 flex justify-end gap-2">
                                    <button type="button" class="px-4 py-2 bg-gray-200 rounded" @click="openPicker = false">Cerrar</button>
                                    <button type="button" class="px-4 py-2 bg-emerald-600 text-white rounded hover:bg-emerald-700" @click="openPicker = false">Listo</button>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-3">
                        <a href="{{ route('groups.index') }}" class="px-4 py-2 bg-gray-200 rounded">Cancelar</a>
                        <x-button>Guardar</x-button>
                    </div>
                </form>
            </x-card>
        </div>
    </div>
</x-app-layout>
