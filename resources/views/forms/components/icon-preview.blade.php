@php
    $icon = $getState(); // ambil state kolom 'ikon'
@endphp

<div class="w-14 h-14 rounded-lg flex items-center justify-center
    bg-gray-100 dark:bg-gray-800 border border-gray-300 dark:border-gray-700">

    @if ($icon)
        <ion-icon
            name="{{ $icon }}"
            class="text-4xl"
            style="color: var(--primary-600, #4f46e5);">
        </ion-icon>
    @else
        <span class="text-[10px] text-gray-400 text-center px-1">
            -
        </span>
    @endif
</div>
