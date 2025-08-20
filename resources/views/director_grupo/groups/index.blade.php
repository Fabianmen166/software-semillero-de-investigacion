<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Mis semilleros') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="p-6">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Nombre</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Proyectos</th>
                                    <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Integrantes</th>
                                    <th class="px-4 py-2 text-right text-xs font-medium text-gray-500 uppercase">Acciones</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @forelse ($groups as $g)
                                    <tr>
                                        <td class="px-4 py-2">{{ $g->name }}</td>
                                        <td class="px-4 py-2">{{ $g->projects_count }}</td>
                                        <td class="px-4 py-2">{{ $g->members_count }}</td>
                                        <td class="px-4 py-2 text-right">
                                            <a href="{{ route('director_grupo.groups.members', $g) }}" class="text-indigo-600 hover:underline text-sm">Ver integrantes</a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-4 py-6 text-center text-gray-500">No tienes semilleros asignados.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4">
                        {{ $groups->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
