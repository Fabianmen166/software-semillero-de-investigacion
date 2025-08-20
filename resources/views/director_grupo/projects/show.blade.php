<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Detalles del proyecto') }} — {{ $project->title }}
        </h2>
    </x-slot>

    <div class="py-4">
        <div class="space-y-6">
            <x-card :title="'Resumen del proyecto'">
                <x-slot name="actions">
                    <a href="{{ route('director_grupo.projects.edit', $project) }}" class="px-3 py-2 bg-indigo-600 text-white rounded text-sm hover:bg-indigo-700">Editar</a>
                </x-slot>
                <div class="mt-4 grid grid-cols-1 md:grid-cols-4 gap-4 text-sm text-gray-700">
                    <div>
                        <div class="font-semibold text-gray-900">Semillero</div>
                        <div>{{ optional($project->group)->name }}</div>
                    </div>
                    <div>
                        <div class="font-semibold text-gray-900">Director</div>
                        <div>{{ optional($project->group?->director)->name }}</div>
                    </div>
                    <div>
                        <div class="font-semibold text-gray-900">Fase actual</div>
                        <div><x-badge>{{ $project->phase }}</x-badge></div>
                    </div>
                    <div>
                        <div class="font-semibold text-gray-900">Estado</div>
                        <div><x-badge color="{{ $project->status === 'activo' ? 'emerald' : ($project->status === 'completado' ? 'blue' : 'gray') }}">{{ $project->status }}</x-badge></div>
                    </div>
                </div>
            </x-card>

                    @php
                        $currentPhase = $project->phases->firstWhere('phase', $project->phase);
                    @endphp

                    <x-card title="Fase actual">
                            <div class="flex flex-wrap justify-between items-center">
                                <div class="font-medium text-gray-900">{{ ucfirst($project->phase) }}</div>
                                <div class="text-sm text-gray-600">
                                    <span class="me-2">Inicio: {{ $currentPhase?->start_date?->format('Y-m-d') ?? '—' }}</span>
                                    <span>Fin: {{ $currentPhase?->end_date?->format('Y-m-d') ?? '—' }}</span>
                                </div>
                            </div>
                            
                    </x-card>


            <x-card title="Integrantes del proyecto">
                <div class="flex items-center justify-between mb-3">
                    <div class="text-sm text-gray-700">Lista completa de integrantes asociados al proyecto.</div>
                    <div class="w-64">
                        <x-input id="project-member-filter" type="text" placeholder="Filtrar por nombre..." class="w-full" />
                    </div>
                </div>

                @php
                    // Usuarios asociados al proyecto (por ProjectMember)
                    $fromProjectMembers = collect($project->members ?? [])->map(function($pm){
                        return $pm instanceof \App\Models\ProjectMember ? ($pm->groupMember?->user) : null;
                    })->filter();
                    $countProjectUsers = $fromProjectMembers->count();

                    // Usuarios del semillero del proyecto (por GroupMember)
                    $fromGroupMembers = collect(optional($project->group)->members ?? [])->map(function($gm){
                        return $gm instanceof \App\Models\GroupMember ? $gm->user : null;
                    })->filter();
                    $countGroupUsers = $fromGroupMembers->count();

                    // Unir ambas fuentes (prioriza los de ProjectMember), únicos por id
                    $allUsers = $fromProjectMembers->concat($fromGroupMembers)
                        ->filter()
                        ->unique('id')
                        ->values();

                    // Helper para mostrar un nombre legible
                    $displayUser = function($u){
                        if (!$u) return null;
                        return $u->name ?: ($u->email ?: (isset($u->id) ? ('Usuario #'.$u->id) : null));
                    };
                @endphp

                <div class="text-xs text-gray-500 mb-2">Integrantes encontrados — Proyecto: {{ $countProjectUsers }}, Semillero: {{ $countGroupUsers }}, Total únicos: {{ $allUsers->count() }}</div>

                <ul id="project-member-list" class="list-disc ps-5 text-gray-700">
                    @php $rendered = false; @endphp
                    @foreach($allUsers as $u)
                        @php $label = $displayUser($u); @endphp
                        @if(!empty($label))
                            @php $rendered = true; @endphp
                            <li class="project-member-item">{{ $label }}</li>
                        @endif
                    @endforeach
                    @if(!$rendered)
                        <li class="text-gray-500">No hay integrantes asociados al proyecto. Puedes agregarlos en "Editar" seleccionando aprendices del semillero.</li>
                    @endif
                </ul>

                <script>
                    document.addEventListener('DOMContentLoaded', function () {
                        const input = document.getElementById('project-member-filter');
                        const list = document.getElementById('project-member-list');
                        if (!input || !list) return;
                        const items = Array.from(list.querySelectorAll('.project-member-item'));
                        function normalize(s){ return (s || '').toString().toLowerCase().normalize('NFD').replace(/\p{Diacritic}+/gu,''); }
                        let timer;
                        input.addEventListener('input', function(e){
                            clearTimeout(timer);
                            const q = normalize(e.target.value);
                            timer = setTimeout(() => {
                                items.forEach(li => {
                                    const name = normalize(li.textContent);
                                    li.style.display = name.includes(q) ? '' : 'none';
                                });
                            }, 120);
                        });
                    });
                </script>
            </x-card>
        </div>
    </div>
</x-app-layout>
