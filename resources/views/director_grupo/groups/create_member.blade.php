<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Agregar aprendiz a:') }} {{ $group->name }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow rounded-lg">
                <div class="p-6">
                    <div class="mb-4">
                        <a href="{{ route('director_grupo.groups.members', $group) }}" class="text-sm text-gray-600 hover:text-gray-800">&larr; Volver a integrantes</a>
                    </div>

                    <form action="{{ route('director_grupo.groups.members.store', $group) }}" method="POST" class="space-y-4">
                        @csrf

                        <div>
                            <label class="block text-sm text-gray-600 mb-1">Aprendiz</label>
                            <input type="hidden" name="user_id" id="user_id" value="{{ old('user_id') }}" />
                            <input type="text" id="apprentice_search" name="apprentice_name" autocomplete="off" value="{{ old('apprentice_name') }}" placeholder="Busca por nombre o correo" class="w-full border-gray-300 rounded" />
                            <div id="apprentice_suggestions" class="mt-1 border border-gray-200 rounded bg-white shadow max-h-56 overflow-auto hidden"></div>
                            @error('apprentice_name')
                                <div class="text-sm text-red-600 mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="flex items-center gap-3">
                            <button class="px-4 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">Agregar</button>
                            <a href="{{ route('director_grupo.groups.members', $group) }}" class="px-4 py-2 text-gray-700 hover:text-gray-900">Cancelar</a>
                        </div>
                    </form>
                    <script>
                        (function() {
                            const input = document.getElementById('apprentice_search');
                            const box = document.getElementById('apprentice_suggestions');
                            const hidden = document.getElementById('user_id');
                            const searchUrl = @json(route('director_grupo.groups.apprentices.search', $group));

                            let controller = null;
                            let debounceTimer = null;

                            function clearSuggestions() {
                                box.innerHTML = '';
                                box.classList.add('hidden');
                            }

                            function render(items) {
                                if (!items.length) return clearSuggestions();
                                box.innerHTML = items.map(u => `
                                    <button type="button" data-id="${u.id}" data-label="${u.name} (${u.email})" class="w-full text-left px-3 py-2 hover:bg-gray-100">
                                        <span class="font-medium">${u.name}</span>
                                        <span class="text-gray-600"> — ${u.email}</span>
                                    </button>
                                `).join('');
                                box.classList.remove('hidden');
                            }

                            box.addEventListener('click', (e) => {
                                const btn = e.target.closest('button[data-id]');
                                if (!btn) return;
                                const id = btn.getAttribute('data-id');
                                const label = btn.getAttribute('data-label');
                                hidden.value = id;
                                input.value = label;
                                clearSuggestions();
                            });

                            input.addEventListener('input', () => {
                                hidden.value = '';
                                const q = input.value.trim();
                                if (!q) return clearSuggestions();
                                clearTimeout(debounceTimer);
                                debounceTimer = setTimeout(async () => {
                                    try {
                                        if (controller) controller.abort();
                                        controller = new AbortController();
                                        const resp = await fetch(`${searchUrl}?q=${encodeURIComponent(q)}`, { signal: controller.signal });
                                        if (!resp.ok) return clearSuggestions();
                                        const data = await resp.json();
                                        render(data);
                                    } catch (_) { clearSuggestions(); }
                                }, 250);
                            });

                            document.addEventListener('click', (ev) => {
                                if (!box.contains(ev.target) && ev.target !== input) {
                                    clearSuggestions();
                                }
                            });
                        })();
                    </script>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
