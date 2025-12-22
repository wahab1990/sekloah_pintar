@php
    $statusSteps = [
        'baru'               => ['label' => 'Baru', 'icon' => 'document-text-outline', 'color' => 'gray'],
        'proses_verifikasi'  => ['label' => 'Verifikasi', 'icon' => 'shield-checkmark-outline', 'color' => 'yellow'],
        'tes'                => ['label' => 'Tes', 'icon' => 'create-outline', 'color' => 'blue'],
        'lulus'              => ['label' => 'Lulus', 'icon' => 'checkmark-done-outline', 'color' => 'green'],
        'gagal'              => ['label' => 'Gagal', 'icon' => 'close-circle-outline', 'color' => 'red'],
        'daftar_ulang'       => ['label' => 'Daftar Ulang', 'icon' => 'people-outline', 'color' => 'purple'],
        'selesai'            => ['label' => 'Selesai', 'icon' => 'ribbon-outline', 'color' => 'emerald'],
    ];

    $curStatus = $siswa->status;
    $isActiveReached = true;
@endphp

<div class="bg-white dark:bg-gray-800 p-4 rounded-2xl shadow-md mb-5">
    <div class="flex items-center justify-between">

        @foreach($statusSteps as $key => $step)
            @php
                $isActive = ($key === $curStatus);
                $achieved = $isActiveReached;

                if ($key === $curStatus) $isActiveReached = false;
            @endphp

            <div class="flex flex-col items-center w-full">
                {{-- Icon bulat --}}
                <div class="
                    w-9 h-9 flex items-center justify-center rounded-full text-xs font-bold
                    transition-all duration-300
                    @if($achieved)
                        bg-{{ $step['color'] }}-600 text-white shadow-lg
                    @elseif($isActive)
                        border-2 border-{{ $step['color'] }}-600 text-{{ $step['color'] }}-600
                        bg-white dark:bg-gray-900
                    @else
                        bg-gray-200 dark:bg-gray-700 text-gray-400
                    @endif
                ">
                    <ion-icon name="{{ $step['icon'] }}" class="text-lg"></ion-icon>
                </div>

                <span class="text-[10px] mt-1 text-center font-semibold
                    @if($isActive) text-{{ $step['color'] }}-600 @endif">
                    {{ $step['label'] }}
                </span>
            </div>

            @if(!$loop->last)
                <div class="flex-1 h-[2px] mx-1
                    @if($achieved)
                        bg-{{ $step['color'] }}-600
                    @else
                        bg-gray-300 dark:bg-gray-600
                    @endif">
                </div>
            @endif
        @endforeach

    </div>
</div>
