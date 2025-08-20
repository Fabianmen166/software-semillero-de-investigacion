<div class="space-y-4">
    <div>
        <x-label for="title" value="Título" />
        <x-input id="title" name="title" type="text" class="mt-1 block w-full" :value="old('title', $event->title ?? '')" required />
        <x-input-error for="title" class="mt-2" />
    </div>

    <div>
        <x-label for="description" value="Descripción" />
        <textarea id="description" name="description" class="mt-1 block w-full border-gray-300 rounded" rows="4">{{ old('description', $event->description ?? '') }}</textarea>
        <x-input-error for="description" class="mt-2" />
    </div>

    <div>
        <x-label for="event_date" value="Fecha y hora" />
        @php(
            $dt = old('event_date', isset($event) && $event->event_date ? $event->event_date->format('Y-m-d\TH:i') : '')
        )
        <input id="event_date" name="event_date" type="datetime-local" class="mt-1 block w-full border-gray-300 rounded" value="{{ $dt }}" required />
        <x-input-error for="event_date" class="mt-2" />
    </div>
</div>
