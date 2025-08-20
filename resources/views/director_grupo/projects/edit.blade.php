<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Editar proyecto') }} — {{ $project->title }}
        </h2>
    </x-slot>

    <div class="py-4">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <x-card title="Editar proyecto">
                <form method="POST" action="{{ route('director_grupo.projects.update', $project) }}" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <x-label for="phase" value="Fase" />
                            <select id="phase" name="phase" class="mt-1 block w-full border-emerald-300 rounded" required>
                                @php($phase = old('phase', $project->phase))
                                <option value="propuesta" @selected($phase==='propuesta')>Propuesta</option>
                                <option value="analisis" @selected($phase==='analisis')>Análisis</option>
                                <option value="diseno" @selected($phase==='diseno')>Diseño</option>
                                <option value="desarrollo" @selected($phase==='desarrollo')>Desarrollo</option>
                                <option value="prueba" @selected($phase==='prueba')>Prueba</option>
                                <option value="implantacion" @selected($phase==='implantacion')>Implantación</option>
                            </select>
                            <x-input-error for="phase" class="mt-2" />
                        </div>
                        <div>
                            <x-label for="status" value="Estado" />
                            <select id="status" name="status" class="mt-1 block w-full border-emerald-300 rounded" required>
                                @php($status = old('status', $project->status))
                                <option value="activo" @selected($status==='activo')>Activo</option>
                                <option value="inactivo" @selected($status==='inactivo')>Inactivo</option>
                                <option value="completado" @selected($status==='completado')>Completado</option>
                            </select>
                            <x-input-error for="status" class="mt-2" />
                        </div>
                    </div>

                    <div class="mt-2">
                        <x-label value="Aprendices del semillero (miembros del proyecto)" />
                        <input type="hidden" id="group_id" value="{{ $project->group_id }}" />
                        <div id="member-box" class="mt-2 border border-emerald-200 rounded p-3 text-sm text-gray-700 bg-white/60">
                            <div class="text-gray-500" id="member-hint">Cargando integrantes…</div>
                            <div id="member-list" class="grid grid-cols-1 md:grid-cols-2 gap-2 mt-2"></div>
                        </div>
                        <x-input-error for="member_ids" class="mt-2" />
                        <x-input-error for="member_ids.*" class="mt-2" />
                        <script>
                            document.addEventListener('DOMContentLoaded', function() {
                                const hiddenGroup = document.getElementById('group_id');
                                const list = document.getElementById('member-list');
                                const hint = document.getElementById('member-hint');
                                const preset = @json($selectedMemberIds ?? []);
                                const oldSelected = @json(old('member_ids', []));
                                const selected = (oldSelected && oldSelected.length) ? oldSelected : preset;
                                const routeTemplate = "{{ route('groups.members.active', ['group' => '__GROUP__']) }}";

                                async function loadMembers(groupId) {
                                    if (!groupId) { list.innerHTML = ''; hint.textContent = 'No se especificó semillero.'; return; }
                                    hint.textContent = 'Cargando integrantes…';
                                    list.innerHTML = '';
                                    try {
                                        const url = routeTemplate.replace('__GROUP__', groupId);
                                        const res = await fetch(url, { headers: { 'Accept': 'application/json' } });
                                        const data = await res.json();
                                        if (!Array.isArray(data) || data.length === 0) {
                                            hint.textContent = 'No hay integrantes activos en este semillero.';
                                            return;
                                        }
                                        hint.textContent = '';
                                        list.innerHTML = data.map(m => {
                                            const checked = selected.includes(m.id) ? 'checked' : '';
                                            const safeName = (m.name ?? 'Sin nombre').replace(/</g,'&lt;');
                                            return `<label class=\"flex items-center gap-2\"><input type=\"checkbox\" name=\"member_ids[]\" value=\"${m.id}\" ${checked}/> <span>${safeName}</span></label>`;
                                        }).join('');
                                    } catch (e) {
                                        hint.textContent = 'No se pudo cargar la lista de integrantes.';
                                    }
                                }

                                if (hiddenGroup && hiddenGroup.value) {
                                    loadMembers(hiddenGroup.value);
                                }
                            });
                        </script>
                    </div>

                    <div class="flex items-center justify-end gap-2">
                        <a href="{{ route('director_grupo.projects.show', $project) }}" class="px-3 py-2 bg-gray-300 text-gray-900 border border-gray-400 rounded hover:bg-gray-400">Cancelar</a>
                        <x-button>Guardar</x-button>
                    </div>
                </form>
            </x-card>
        </div>
    </div>
</x-app-layout>
