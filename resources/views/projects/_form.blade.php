<div class="space-y-4">
    @if(!empty($showGroupSelect) && $showGroupSelect)
        <div>
            <x-label for="group_id" value="Semillero" />
            <select id="group_id" name="group_id" class="mt-1 block w-full border-gray-300 rounded" required>
                <option value="">Seleccionar semillero…</option>
                @foreach(($groups ?? []) as $g)
                    <option value="{{ $g->id }}" @selected(old('group_id')==$g->id)>{{ $g->name }}</option>
                @endforeach
            </select>
            <x-input-error for="group_id" class="mt-2" />
        </div>
    @endif

    <div>
        <x-label for="title" value="Título" />
        <x-input id="title" name="title" type="text" class="mt-1 block w-full" :value="old('title', $project->title ?? '')" required />
        <x-input-error for="title" class="mt-2" />
    </div>

    <div>
        <x-label for="description" value="Descripción" />
        <textarea id="description" name="description" class="mt-1 block w-full border-gray-300 rounded" rows="4">{{ old('description', $project->description ?? '') }}</textarea>
        <x-input-error for="description" class="mt-2" />
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <x-label for="phase" value="Fase" />
            <select id="phase" name="phase" class="mt-1 block w-full border-gray-300 rounded" required>
                @php($phase = old('phase', $project->phase ?? 'propuesta'))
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
            <select id="status" name="status" class="mt-1 block w-full border-gray-300 rounded" required>
                @php($status = old('status', $project->status ?? 'activo'))
                <option value="activo" @selected($status==='activo')>Activo</option>
                <option value="inactivo" @selected($status==='inactivo')>Inactivo</option>
                <option value="completado" @selected($status==='completado')>Completado</option>
            </select>
            <x-input-error for="status" class="mt-2" />
        </div>
    </div>
</div>

<div class="mt-6">
    <x-label value="Aprendices del semillero (miembros del proyecto)" />
    <div id="member-box" class="mt-2 border rounded p-3 text-sm text-gray-700">
        <div class="text-gray-500" id="member-hint">Selecciona un semillero para listar sus integrantes activos.</div>
        <div id="member-list" class="grid grid-cols-1 md:grid-cols-2 gap-2 mt-2"></div>
    </div>
    <x-input-error for="member_ids" class="mt-2" />
    <x-input-error for="member_ids.*" class="mt-2" />
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const groupSelect = document.getElementById('group_id');
            const list = document.getElementById('member-list');
            const hint = document.getElementById('member-hint');
            const preset = @json(isset($project) && method_exists($project, 'members') ? ($project->members->pluck('group_member_id')->all() ?? []) : []);
            const oldSelected = @json(old('member_ids', []));
            const selected = (oldSelected && oldSelected.length) ? oldSelected : preset;
            const hiddenGroup = document.querySelector('input#group_id[type="hidden"]');
            const routeTemplate = "{{ route('groups.members.active', ['group' => '__GROUP__']) }}";

            async function loadMembers(groupId) {
                if (!groupId) { list.innerHTML = ''; hint.textContent = 'Selecciona un semillero para listar sus integrantes activos.'; return; }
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

            if (groupSelect) {
                groupSelect.addEventListener('change', e => loadMembers(e.target.value));
                if (groupSelect.value) { loadMembers(groupSelect.value); }
            } else if (hiddenGroup && hiddenGroup.value) {
                loadMembers(hiddenGroup.value);
            }
        });
    </script>
</div>
