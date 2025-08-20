<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Mi panel de aprendiz') }}
        </h2>
    </x-slot>

    <div class="py-4">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <x-card title="Mis semilleros">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-emerald-100">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Nombre</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Director</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse($groups as $g)
                                <tr>
                                    <td class="px-4 py-2 font-medium text-gray-900">{{ $g->name }}</td>
                                    <td class="px-4 py-2">
                                        @if($g->director)
                                            <x-badge>{{ $g->director->name }}</x-badge>
                                        @else
                                            <x-badge color="gray">Sin asignar</x-badge>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="px-4 py-6 text-center text-gray-500">No perteneces a ningún semillero.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </x-card>

            <x-card title="Mis proyectos">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-emerald-100">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Título</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Semillero</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Fase actual</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Estado</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse($projects as $p)
                                <tr>
                                    <td class="px-4 py-2 font-medium text-gray-900">{{ $p->title }}</td>
                                    <td class="px-4 py-2">{{ optional($p->group)->name }}</td>
                                    <td class="px-4 py-2"><x-badge>{{ $p->phase }}</x-badge></td>
                                    <td class="px-4 py-2">
                                        <x-badge color="{{ $p->status === 'activo' ? 'emerald' : ($p->status === 'completado' ? 'blue' : 'gray') }}">{{ $p->status }}</x-badge>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-6 text-center text-gray-500">No participas en proyectos.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </x-card>

            <x-card title="Calendario de eventos">
                <div class="flex items-center justify-between">
                    <p class="text-sm text-gray-600">Consulta los eventos institucionales publicados por la administración.</p>
                    <a href="{{ route('events.calendar') }}" class="px-3 py-2 bg-emerald-600 text-white rounded text-sm hover:bg-emerald-700">Abrir calendario</a>
                </div>
            </x-card>
        </div>
    </div>
</x-app-layout>
