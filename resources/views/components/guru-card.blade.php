@props(['icon' => 'stats-chart-outline', 'title' => 'Data', 'color' => 'blue', 'value' => 0, 'isText' => false])

@php
$colorMap = [
    'blue' => ['border' => 'border-blue-500', 'text' => 'text-blue-600', 'icon' => 'text-blue-400'],
    'purple' => ['border' => 'border-purple-500', 'text' => 'text-purple-600', 'icon' => 'text-purple-400'],
    'yellow' => ['border' => 'border-yellow-500', 'text' => 'text-yellow-600', 'icon' => 'text-yellow-400'],
    'indigo' => ['border' => 'border-indigo-500', 'text' => 'text-indigo-600', 'icon' => 'text-indigo-400'],
    'green' => ['border' => 'border-green-500', 'text' => 'text-green-600', 'icon' => 'text-green-400'],
    'pink' => ['border' => 'border-pink-500', 'text' => 'text-pink-600', 'icon' => 'text-pink-400'],
];
$style = $colorMap[$color] ?? $colorMap['blue'];
@endphp

<div class="bg-white rounded-2xl shadow-sm hover:shadow-lg transition-all p-5 border-t-4 {{ $style['border'] }} group hover:-translate-y-1">
    <div class="flex items-center justify-between">
        <div>
            <h3 class="text-gray-500 text-sm">{{ $title }}</h3>
            @if($isText)
                <p class="text-lg font-semibold {{ $style['text'] }} mt-1">{{ $value }}</p>
            @else
                <p class="text-3xl font-bold {{ $style['text'] }} mt-1">{{ $value }}</p>
            @endif
        </div>
        <ion-icon name="{{ $icon }}" class="{{ $style['icon'] }} text-4xl"></ion-icon>
    </div>
</div>
