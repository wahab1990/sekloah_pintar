@props(['name' => null, 'size' => 'text-3xl'])

@if ($name)
    <ion-icon name="{{ $name }}" class="{{ $size }}" style="color:var(--primary-600)"></ion-icon>
@else
    <span class="text-[10px] text-gray-400 text-center px-1">Tidak ada</span>
@endif
