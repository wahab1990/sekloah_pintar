<div class="flex items-center gap-3">
    {{-- Logo normal --}}
    @if($logo)
        <img src="{{ $logo }}" alt="Logo" class="h-9 w-9 rounded-md object-cover hidden lg:block">
        {{-- Mini logo untuk sidebar collapse --}}
        <img src="{{ $logo }}" alt="Logo" class="h-8 w-8 rounded-full object-cover block lg:hidden">
    @endif

    {{-- Nama sekolah (hanya tampil kalau sidebar expanded / lg) --}}
    <span class="font-bold text-base text-gray-900 hidden lg:block">
        {{ $name }}
    </span>
</div>
