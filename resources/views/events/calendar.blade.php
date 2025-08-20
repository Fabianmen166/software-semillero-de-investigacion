<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Calendario de eventos</h2>
    </x-slot>

    <div class="py-4">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">
            @if (session('status'))
                <div class="mb-4 p-3 bg-green-100 text-green-800 rounded">{{ session('status') }}</div>
            @endif

            <x-card>
                <div class="flex items-center justify-between">
                    <div class="text-gray-700">Publica y organiza los eventos generales del semillero.</div>
                    @if(auth()->user()?->role === 'directora')
                        <a href="{{ route('events.create') }}" class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded">Nuevo evento</a>
                    @endif
                </div>
            </x-card>

            <x-card>
                <div id="calendar" class="p-2"></div>
            </x-card>

            <!-- Modal -->
            <div id="event-modal" class="fixed inset-0 z-50 hidden" aria-hidden="true">
                <div class="absolute inset-0 bg-black/40"></div>
                <div class="relative mx-auto mt-24 w-full max-w-lg">
                    <div class="bg-white rounded shadow-lg p-6 border border-emerald-200">
                        <div class="flex items-start justify-between">
                            <h3 id="em-title" class="text-lg font-semibold text-emerald-900"></h3>
                            <button id="em-close" class="text-gray-500 hover:text-gray-700">✕</button>
                        </div>
                        <div class="mt-3 text-sm text-gray-700">
                            <div id="em-datetime" class="text-gray-500"></div>
                            <div id="em-creator" class="text-gray-500 mt-1"></div>
                            <p id="em-description" class="mt-2 whitespace-pre-line"></p>
                        </div>
                        <div class="mt-6 flex items-center justify-end gap-2">
                            @if(auth()->user()?->role === 'directora')
                                <a id="em-edit" href="#" class="px-3 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded">Editar</a>
                                <form id="em-delete-form" method="POST" action="#" onsubmit="return confirm('¿Eliminar este evento?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="px-3 py-2 bg-red-600 text-white rounded">Eliminar</button>
                                </form>
                            @endif
                            <button id="em-cancel" class="px-3 py-2 bg-gray-200 rounded">Cerrar</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.9/index.global.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const el = document.getElementById('calendar');
            const calendar = new FullCalendar.Calendar(el, {
                initialView: 'dayGridMonth',
                locale: 'es',
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek,timeGridDay,listWeek'
                },
                events: {
                    url: '{{ route('events.feed') }}',
                    failure: function() { alert('No se pudo cargar el calendario'); }
                },
                eventClick: function(info) {
                    const e = info.event;
                    const props = e.extendedProps || {};
                    const modal = document.getElementById('event-modal');
                    const title = document.getElementById('em-title');
                    const desc = document.getElementById('em-description');
                    const dt = document.getElementById('em-datetime');
                    const creatorEl = document.getElementById('em-creator');
                    const edit = document.getElementById('em-edit');
                    const delForm = document.getElementById('em-delete-form');

                    title.textContent = e.title || 'Evento';
                    desc.textContent = (props.description || '').trim();
                    const start = e.start ? new Date(e.start) : null;
                    const end = e.end ? new Date(e.end) : null;
                    dt.textContent = start ? `Fecha: ${start.toLocaleString('es-CO')}` + (end ? ` - ${end.toLocaleString('es-CO')}` : '') : '';
                    creatorEl.textContent = props.creator ? `Creado por: ${props.creator}` : '';

                    const editTemplate = "{{ route('events.edit', ['event' => '__ID__']) }}";
                    const delTemplate  = "{{ route('events.destroy', ['event' => '__ID__']) }}";
                    if (edit) {
                        edit.href = editTemplate.replace('__ID__', e.id);
                    }
                    if (delForm) {
                        delForm.action = delTemplate.replace('__ID__', e.id);
                    }

                    modal.classList.remove('hidden');

                    // Focus close for accessibility
                    document.getElementById('em-close').focus();
                }
            });
            calendar.render();

            // Modal controls
            const modal = document.getElementById('event-modal');
            const closeBtn = document.getElementById('em-close');
            const cancelBtn = document.getElementById('em-cancel');
            function closeModal(){ modal.classList.add('hidden'); }
            closeBtn.addEventListener('click', closeModal);
            cancelBtn.addEventListener('click', closeModal);
            modal.addEventListener('click', function(evt){
                if (evt.target === modal) closeModal();
            });
        });
    </script>
</x-app-layout>
