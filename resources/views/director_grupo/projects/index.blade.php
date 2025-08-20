<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Mis proyectos') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="p-6">
                    <div class="mb-4 flex justify-end">
                        <a href="{{ route('director_grupo.projects.create') }}" class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700 text-sm">Crear proyecto</a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Título</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Semillero</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Fase</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Estado</th>
                                    <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">Acciones</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @forelse ($projects as $p)
                                    <tr>
                                        <td class="px-4 py-2">{{ $p->title }}</td>
                                        <td class="px-4 py-2">{{ optional($p->group)->name }}</td>
                                        <td class="px-4 py-2">{{ $p->phase }}</td>
                                        <td class="px-4 py-2">{{ $p->status }}</td>
                                        <td class="px-4 py-2 text-right space-x-3">
                                            <a href="{{ route('director_grupo.projects.show', $p) }}" class="text-indigo-600 hover:underline text-sm">Detalles</a>
                                            <a href="{{ route('director_grupo.projects.edit', $p) }}" class="text-gray-700 hover:underline text-sm">Editar</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-4 py-6 text-center text-gray-500">No hay proyectos.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $projects->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
