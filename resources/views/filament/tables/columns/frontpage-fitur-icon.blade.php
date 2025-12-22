@php
// state = nilai kolom 'ikon' dari database, contoh: "school-outline"
$icon = $getState();
@endphp

<div class="flex items-center justify-center">
    @if ($icon)
    {{-- Pakai Ionicons web component, sama seperti di frontpage --}}
    <ion-icon
        name="{{ $icon }}"
        class="text-2xl"
        style="color: var(--primary-600, #4f46e5);"></ion-icon>
    @else
    <span class="text-xs text-gray-400">-</span>
    @endif
</div>