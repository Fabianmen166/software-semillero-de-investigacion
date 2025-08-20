<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Nuevo proyecto</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded shadow">
                <form method="POST" action="{{ isset($group) ? route('groups.projects.store', $group) : route('projects.store') }}" class="space-y-6">
                    @csrf
                    @if(isset($group))
                        <input type="hidden" name="group_id" id="group_id" value="{{ $group->id }}" />
                    @endif
                    @php($showGroupSelect = !isset($group))
                    @include('projects._form', ['showGroupSelect' => $showGroupSelect])
                    <div class="flex items-center justify-end gap-2">
                        <a href="{{ route('projects.index') }}" class="px-3 py-2 bg-gray-200 rounded">Cancelar</a>
                        <x-button>Crear</x-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
