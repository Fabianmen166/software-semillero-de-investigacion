<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Panel de Directora') }}
        </h2>
    </x-slot>

    <div class="py-4">
        <div class="space-y-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <x-card>
                    <div class="text-emerald-700 text-sm">Semilleros</div>
                    <div class="text-3xl font-extrabold text-emerald-900">{{ $stats['groups'] }}</div>
                    <a href="{{ route('groups.index') }}" class="text-emerald-700 hover:underline text-sm">Gestionar semilleros</a>
                </x-card>
                <x-card>
                    <div class="text-emerald-700 text-sm">Proyectos</div>
                    <div class="text-3xl font-extrabold text-emerald-900">{{ $stats['projects'] }}</div>
                    <a href="{{ route('projects.index') }}" class="text-emerald-700 hover:underline text-sm">Ver proyectos</a>
                </x-card>
                <x-card>
                    <div class="text-emerald-700 text-sm">Integrantes</div>
                    <div class="text-3xl font-extrabold text-emerald-900">{{ $stats['members'] }}</div>
                    <a href="#" class="text-emerald-700 hover:underline text-sm">Ver integrantes</a>
                </x-card>
                <x-card>
                    <div class="text-emerald-700 text-sm">Calendario</div>
                    <div class="text-3xl font-extrabold text-emerald-900">Eventos</div>
                    <a href="{{ route('events.calendar') }}" class="text-emerald-700 hover:underline text-sm">Ver calendario</a>
                </x-card>
            </div>

            <x-card title="Semilleros recientes">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-emerald-100">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Nombre</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Director</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Creado</th>
                                <th class="px-4 py-2"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($latestGroups as $g)
                                <tr>
                                    <td class="px-4 py-2 font-medium text-gray-900">{{ $g->name }}</td>
                                    <td class="px-4 py-2">
                                        @if($g->director)
                                            <x-badge>{{ $g->director->name }}</x-badge>
                                        @else
                                            <x-badge color="gray">Sin asignar</x-badge>
                                        @endif
                                    </td>
                                    <td class="px-4 py-2 text-gray-700">{{ $g->created_at?->format('Y-m-d') }}</td>
                                    <td class="px-4 py-2 text-right">
                                        <a class="text-indigo-600 hover:underline" href="{{ route('groups.edit', $g) }}">Editar</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-6 text-center text-gray-500">Sin semilleros aún</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </x-card>
        </div>
    </div>
</x-app-layout>
