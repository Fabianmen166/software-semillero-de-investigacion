@props(['title' => null, 'actions' => null])
<div {{ $attributes->merge(['class' => 'bg-white/90 backdrop-blur rounded-xl shadow-sm ring-1 ring-emerald-100']) }}>
    @if ($title || $actions)
        <div class="px-5 py-4 border-b border-emerald-100/60 flex items-center justify-between">
            <h3 class="text-lg font-semibold text-emerald-800">{{ $title }}</h3>
            <div class="flex items-center gap-2">{{ $actions }}</div>
        </div>
    @endif
    <div class="p-5">
        {{ $slot }}
    </div>
</div>
