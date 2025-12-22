@props([
    'title' => 'Judul',
    'value' => '0',
    'icon' => 'stats-chart-outline',
    'color' => 'blue',
])

<div class="bg-white rounded-2xl shadow-sm hover:shadow-lg transition-all p-5 border-t-4 border-{{ $color }}-500 group hover:-translate-y-1">
    <div class="flex items-center justify-between">
        <div>
            <h3 class="text-gray-500 text-sm">{{ $title }}</h3>
            <p class="text-3xl font-bold text-{{ $color }}-600 mt-1">{{ $value }}</p>
        </div>
        <ion-icon name="{{ $icon }}" class="text-{{ $color }}-400 text-4xl"></ion-icon>
    </div>
</div>

<style>
.group:hover ion-icon { transform: scale(1.1); transition: 0.3s ease; }
</style>
