<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Grupos / Semilleros') }}
        </h2>
    </x-slot>

    <div class="py-4">
        <div class="space-y-4">
            <div class="flex items-center justify-between">
                <h1 class="text-2xl font-bold text-emerald-900">Grupos / Semilleros</h1>
                <a href="{{ route('groups.create') }}" class="px-4 py-2 bg-emerald-600 text-white rounded-md hover:bg-emerald-700">Nuevo Grupo</a>
            </div>

            @if (session('status'))
                <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('status') }}</div>
            @endif

            <x-card>
                <table class="min-w-full divide-y divide-emerald-100">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Nombre</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Director</th>
                            <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">Aprendices</th>
                            <th class="px-4 py-2"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach ($groups as $group)
                            <tr>
                                <td class="px-4 py-2 font-medium text-gray-900">{{ $group->name }}</td>
                                <td class="px-4 py-2">
                                    @if($group->director)
                                        <x-badge>{{ $group->director->name }}</x-badge>
                                    @else
                                        <x-badge color="gray">Sin asignar</x-badge>
                                    @endif
                                </td>
                                <td class="px-4 py-2 align-top">
                                    @php
                                        $members = $group->members->sortBy([['status','desc'], fn($m) => strtolower($m->user?->name ?? '')]);
                                    @endphp
                                    @if ($members->isEmpty())
                                        <span class="text-gray-400">—</span>
                                    @else
                                        <div class="max-h-24 overflow-y-auto pr-2">
                                            <ul class="list-disc list-inside text-sm text-gray-700">
                                                @foreach ($members as $m)
                                                    <li>
                                                        {{ $m->user?->name ?? 'Sin nombre' }}
                                                        @if ($m->status !== 'activo')
                                                            <span class="text-xs text-gray-400">({{ $m->status }})</span>
                                                        @endif
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    @endif
                                </td>
                                <td class="px-4 py-2 text-right space-x-3">
                                    <a class="text-emerald-700 hover:underline" href="{{ route('groups.edit', $group) }}">Editar</a>
                                    <form action="{{ route('groups.destroy', $group) }}" method="POST" class="inline" onsubmit="return confirm('¿Eliminar grupo?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="text-red-600 hover:underline">Eliminar</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </x-card>

            <div class="mt-2">{{ $groups->links() }}</div>
        </div>
    </div>
</x-app-layout>
