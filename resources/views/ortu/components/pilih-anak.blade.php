{{-- PILIH ANAK --}}
@if(isset($daftarSiswa) && $daftarSiswa->count() > 1)
<div class="mb-6 px-4">
<br>
    <div class="flex gap-4 overflow-x-auto pb-3 scrollbar-thin scrollbar-thumb-indigo-300 dark:scrollbar-thumb-indigo-600 justify-center">

        @foreach($daftarSiswa as $anak)
            @php
                $aktif = $siswa && $siswa->id === $anak->id;

                $cardBase = 'min-w-[auto] text-left p-5 rounded-2xl shadow-md border backdrop-blur bg-white/70 dark:bg-gray-800/70 transition-all duration-300 cursor-pointer';
                $activeStyle = 'border-transparent ring-indigo-400 shadow-lg bg-gradient-to-r from-indigo-500 to-purple-500 text-white';
                $inactiveStyle = 'border-gray-200 dark:border-gray-700 hover:border-indigo-400 dark:hover:border-indigo-300';

                $cardClass = $aktif ? $cardBase.' '.$activeStyle : $cardBase.' '.$inactiveStyle;
            @endphp

            <form method="GET" action="{{ url()->current() }}" class="inline-block">
                <input type="hidden" name="siswa_id" value="{{ $anak->id }}">

                <button type="submit" class="{{ $cardClass }}">
                    <div class="flex flex-col items-center text-center">

                        {{-- Foto Anak --}}
                        <div class="relative">
                            <img src="{{ $anak->foto ? asset('storage/'.$anak->foto) : asset('images/default-student.png') }}"
                                class="h-16 w-16 rounded-full object-cover shadow-md border-2 border-white dark:border-gray-300">
                            
                            @if($aktif)
                                <span class="absolute -top-0 -right-0 w-5 h-5 bg-green-400 rounded-full border-2 border-white"></span>
                            @endif
                        </div>

                        {{-- Nama --}}
                        <p class="font-bold text-sm mt-3 leading-tight">
                            {{ $anak->nama }}
                        </p>

                        {{-- Kelas --}}
                        <p class="text-xs opacity-80">
                            {{ $anak->kelas->nama_kelas ?? '-' }}
                        </p>

                        {{-- Saldo jika aktif --}}
                        @if($aktif)
                        <p class="text-xs font-semibold mt-3 py-1 px-2 rounded-lg bg-white/20 backdrop-blur-sm">
                            Saldo: Rp {{ number_format($anak->saldo_tabungan, 0, ',', '.') }}
                        </p>
                        @endif

                    </div>
                </button>
            </form>
        @endforeach

    </div>
</div>
@endif
