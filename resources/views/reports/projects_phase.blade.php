<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Reporte: Estado de avance de proyectos (por fase)</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-4 rounded shadow mb-4">
                <form method="GET" action="{{ route('reports.projects.phase') }}" class="grid grid-cols-1 md:grid-cols-4 gap-3 items-end">
                    <div>
                        <x-label for="group_id" value="Semillero" />
                        <select id="group_id" name="group_id" class="mt-1 w-full border-gray-300 rounded">
                            <option value="">Todos</option>
                            @foreach($groups as $g)
                                <option value="{{ $g->id }}" @selected(($filters['group_id'] ?? null) == $g->id)>{{ $g->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <x-label for="status" value="Estado" />
                        <select id="status" name="status" class="mt-1 w-full border-gray-300 rounded">
                            <option value="">Todos</option>
                            @foreach($statuses as $s)
                                <option value="{{ $s }}" @selected(($filters['status'] ?? null) === $s)>{{ ucfirst($s) }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <x-label for="q" value="Buscar" />
                        <x-input id="q" name="q" type="text" class="mt-1 block w-full" :value="($filters['q'] ?? '')" placeholder="Título, Semillero, Fase..." />
                    </div>
                    <div class="flex gap-2">
                        <x-button>Filtrar</x-button>
                        <a class="px-4 py-2 bg-gray-200 rounded" href="{{ route('reports.projects.phase') }}">Limpiar</a>
                        <a class="px-4 py-2 bg-emerald-600 text-white rounded" href="{{ route('reports.projects.phase', array_merge(request()->query(), ['export' => 'csv'])) }}">Exportar CSV</a>
                    </div>
                </form>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                @forelse($summary as $phase => $count)
                    <div class="bg-white p-4 rounded shadow">
                        <div class="text-gray-500 text-sm">Fase</div>
                        <div class="text-xl font-semibold">{{ ucfirst($phase) }}</div>
                        <div class="mt-2 text-indigo-700 font-bold">{{ $count }} proyecto(s)</div>
                    </div>
                @empty
                    <div class="bg-white p-4 rounded shadow col-span-3 text-gray-500">Sin datos para los filtros seleccionados.</div>
                @endforelse
            </div>

            <div class="bg-white p-4 rounded shadow">
                <div class="mb-3 font-semibold">Detalle de proyectos ({{ $projects->count() }})</div>
                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead>
                            <tr class="text-left text-gray-500 text-xs uppercase">
                                <th class="px-4 py-2">Título</th>
                                <th class="px-4 py-2">Semillero</th>
                                <th class="px-4 py-2">Fase</th>
                                <th class="px-4 py-2">Estado</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($projects as $p)
                                <tr class="border-t">
                                    <td class="px-4 py-2">{{ $p->title }}</td>
                                    <td class="px-4 py-2">{{ $p->group?->name }}</td>
                                    <td class="px-4 py-2">{{ ucfirst($p->phase) }}</td>
                                    <td class="px-4 py-2">{{ ucfirst($p->status) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-4 text-center text-gray-500">Sin proyectos</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
