<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Integrantes de:') }} {{ $group->name }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="p-6">
                    <div class="mb-4">
                        <a href="{{ route('director_grupo.groups.index') }}" class="text-sm text-gray-600 hover:text-gray-800">&larr; Volver a mis semilleros</a>
                    </div>
                    @if (session('success'))
                        <div class="mb-4 p-3 rounded bg-green-50 text-green-700 text-sm">{{ session('success') }}</div>
                    @endif
                    <div class="mb-6 flex justify-end">
                        <a href="{{ route('director_grupo.groups.members.create', $group) }}" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">Agregar aprendiz</a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Nombre</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Estado</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Inicio</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Fin</th>
                                    <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">Acciones</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @forelse ($group->members as $m)
                                    <tr>
                                        <td class="px-4 py-2">{{ optional($m->user)->name ?? '—' }}</td>
                                        <td class="px-4 py-2">{{ $m->status ?? '—' }}</td>
                                        <td class="px-4 py-2">{{ $m->start_date?->format('Y-m-d') ?? '—' }}</td>
                                        <td class="px-4 py-2">{{ $m->end_date?->format('Y-m-d') ?? '—' }}</td>
                                        <td class="px-4 py-2 text-right space-x-3">
                                            <a href="{{ route('director_grupo.groups.members.edit', [$group, $m]) }}" class="text-indigo-600 hover:underline text-sm">Editar</a>
                                            <form action="{{ route('director_grupo.groups.members.destroy', [$group, $m]) }}" method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:underline text-sm" onclick="return confirm('¿Eliminar integrante?')">Eliminar</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-4 py-6 text-center text-gray-500">No hay integrantes para este semillero.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
