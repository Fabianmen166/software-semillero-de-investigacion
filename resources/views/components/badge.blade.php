@props(['color' => 'emerald'])
@php
    $map = [
        'emerald' => 'bg-emerald-100 text-emerald-800 ring-emerald-200',
        'lime' => 'bg-lime-100 text-lime-800 ring-lime-200',
        'yellow' => 'bg-yellow-100 text-yellow-800 ring-yellow-200',
        'gray' => 'bg-gray-100 text-gray-800 ring-gray-200',
        'red' => 'bg-red-100 text-red-800 ring-red-200',
        'blue' => 'bg-blue-100 text-blue-800 ring-blue-200',
    ];
    $classes = $map[$color] ?? $map['emerald'];
@endphp
<span {{ $attributes->merge(['class' => "inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium ring-1 $classes"]) }}>
    {{ $slot }}
</span>
