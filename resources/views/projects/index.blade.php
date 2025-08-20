<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Proyectos</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded shadow">
                @if (session('status'))
                    <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('status') }}</div>
                @endif
                <div class="flex items-center justify-between mb-4">
                    <form method="GET" class="flex items-center gap-2">
                        <input type="text" name="q" value="{{ request('q') }}" placeholder="Buscar por Título, Semillero, Fase o Estado" class="border-gray-300 rounded" />
                        <x-button formaction="{{ route('projects.index') }}">Buscar</x-button>
                    </form>
                    <div class="flex items-center gap-2">
                        <a href="{{ route('projects.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-500 focus:bg-indigo-500 active:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition ease-in-out duration-150">Nuevo proyecto</a>
                    </div>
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
                                    <td class="px-4 py-2">{{ $p->group?->name ?? '—' }}</td>
                                    <td class="px-4 py-2">{{ ucfirst($p->phase) }}</td>
                                    <td class="px-4 py-2">{{ ucfirst($p->status) }}</td>
                                    <td class="px-4 py-2 text-right">
                                        <div class="inline-flex items-center gap-3">
                                            <a href="{{ route('projects.pdf', $p) }}" class="text-emerald-700 hover:underline" title="Descargar PDF">PDF</a>
                                            <a href="{{ route('projects.edit', $p) }}" class="text-indigo-600 hover:underline">Editar</a>
                                            <form action="{{ route('projects.destroy', $p) }}" method="POST" class="inline" onsubmit="return confirm('¿Eliminar proyecto? Esta acción no se puede deshacer');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-red-600 hover:underline">Eliminar</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-4 py-6 text-center text-gray-500">Sin proyectos</td>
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
</x-app-layout>
