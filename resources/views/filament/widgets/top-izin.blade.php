<div class="p-4 bg-white dark:bg-gray-800 shadow-lg rounded-xl">
    <h3 class="text-lg font-bold text-blue-600 dark:text-blue-400 mb-3 flex items-center gap-2">
        <x-heroicon-o-ticket class="w-5 h-5" />
        {{ $heading ?? 'Top Izin Keluar' }}
    </h3>

    @if($items->isEmpty())
        <p class="italic text-sm text-gray-500 dark:text-gray-300">
            Belum ada data izin.
        </p>
    @else
        <table class="w-full text-sm">
            <thead class="border-b border-gray-300 dark:border-gray-700">
                <tr>
                    <th class="py-1 text-center w-10">No</th>
                    <th class="py-1 text-left">Nama Siswa</th>
                    <th class="py-1 text-right">Total</th>
                </tr>
            </thead>

            <tbody>
                @foreach($items as $i => $row)
                    <tr class="border-b border-gray-200 dark:border-gray-700">
                        <td class="py-1 text-center">{{ $i+1 }}</td>
                        <td class="py-1">{{ $row->nama_siswa }}</td>
                        <td class="py-1 text-right font-bold text-blue-600 dark:text-blue-400">
                            {{ $row->total_izin }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</div>
