<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Panel de Director de Grupo') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white p-6 rounded-lg shadow">
                    <div class="text-gray-500 text-sm">Mis semilleros</div>
                    <div class="text-3xl font-bold">{{ $stats['groups'] }}</div>
                    <span class="text-gray-400 text-sm">Visualización</span>
                </div>
                <div class="bg-white p-6 rounded-lg shadow">
                    <div class="text-gray-500 text-sm">Proyectos</div>
                    <div class="text-3xl font-bold">{{ $stats['projects'] }}</div>
                    <span class="text-gray-400 text-sm">Visualización</span>
                </div>
                <div class="bg-white p-6 rounded-lg shadow">
                    <div class="text-gray-500 text-sm">Integrantes</div>
                    <div class="text-3xl font-bold">{{ $stats['members'] }}</div>
                    <span class="text-gray-400 text-sm">Visualización</span>
                </div>
            </div>

            <div class="bg-white p-6 rounded-lg shadow mb-6">
                <h3 class="text-lg font-semibold mb-2">Calendario</h3>
                <a href="{{ route('events.calendar') }}" class="text-indigo-600 hover:underline text-sm">Ver calendario</a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                <div class="bg-white p-6 rounded-lg shadow">
                    <h3 class="text-lg font-semibold mb-2">Mis semilleros</h3>
                    <p class="text-sm text-gray-600 mb-3">Gestiona los integrantes de tus semilleros.</p>
                    <a href="{{ route('director_grupo.groups.index') }}" class="text-indigo-600 hover:underline text-sm">Ir a mis semilleros</a>
                </div>
                <div class="bg-white p-6 rounded-lg shadow">
                    <h3 class="text-lg font-semibold mb-2">Mis proyectos</h3>
                    <p class="text-sm text-gray-600 mb-3">Consulta el historial de tus proyectos y sus fases.</p>
                    <a href="{{ route('director_grupo.projects.index') }}" class="text-indigo-600 hover:underline text-sm">Ir a mis proyectos</a>
                </div>
            </div>

            <div class="bg-white p-6 rounded-lg shadow">
                <h3 class="text-lg font-semibold mb-4">Mis semilleros recientes</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Nombre</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Director</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Creado</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($latestGroups as $g)
                                <tr>
                                    <td class="px-4 py-2">{{ $g->name }}</td>
                                    <td class="px-4 py-2">{{ optional($g->director)->name ?? '—' }}</td>
                                    <td class="px-4 py-2">{{ $g->created_at?->format('Y-m-d') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="px-4 py-6 text-center text-gray-500">Sin semilleros aún</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
