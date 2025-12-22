@php
    $state = $getState();
@endphp

<div class="w-14 h-14 rounded-lg flex items-center justify-center 
    bg-gray-100 dark:bg-gray-800 border border-gray-300 dark:border-gray-700">

    @if ($state)
        <ion-icon name="{{ $state }}" class="text-4xl text-primary-600"></ion-icon>
    @else
        <span class="text-[10px] text-gray-400 text-center px-1">None</span>
    @endif
</div>
