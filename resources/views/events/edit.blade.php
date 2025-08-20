<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Editar evento</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded shadow">
                <form method="POST" action="{{ route('events.update', $event) }}" class="space-y-6">
                    @csrf
                    @method('PUT')
                    @include('events._form', ['event' => $event])
                    <div class="flex items-center justify-between">
                        <form method="POST" action="{{ route('events.destroy', $event) }}" onsubmit="return confirm('¿Eliminar evento?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="px-3 py-2 bg-red-100 text-red-700 rounded">Eliminar</button>
                        </form>
                        <div class="flex items-center gap-2">
                            <a href="{{ route('events.calendar') }}" class="px-3 py-2 bg-gray-200 rounded">Cancelar</a>
                            <x-button>Guardar</x-button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
