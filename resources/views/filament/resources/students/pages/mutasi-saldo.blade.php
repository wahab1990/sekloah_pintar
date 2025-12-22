<x-filament::page>
    <div class="w-full space-y-10">

        {{-- Card Info Siswa & Saldo --}}
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow p-4 flex flex-col md:flex-row md:items-center md:justify-between gap-6">
            <div>
                <p class="text-base text-gray-600 dark:text-gray-500">
                    Siswa: <span class="font-semibold text-gray-900 dark:text-white">
                        {{ $student->nama }} ({{ $student->nis }})
                    </span>
                </p>
                <p class="text-base text-gray-600 dark:text-gray-500">
                    Kelas: <span class="font-semibold text-gray-900 dark:text-white">
                        {{ $student->kelas }}
                    </span>
                </p>
            </div>
            <div class="text-right">
                <p class="text-sm text-gray-600 dark:text-gray-400">Saldo Saat Ini</p>
                <p class="text-4xl font-extrabold drop-shadow text-gray-900 dark:text-white">
                    Rp {{ number_format($student->balance ?? 0, 0, ',', '.') }}
                </p>
            </div>
        </div>
        <br>
        {{-- Filter Periode --}}
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow p-4 flex flex-col md:flex-row items-center gap-6">
            <div class="flex-1">
                <label for="startDate" class="block text-sm font-medium text-gray-900 dark:text-gray-200">Dari Tanggal</label>
                <input wire:model.live="startDate" type="date" id="startDate"
                    class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-gray-500 focus:border-gray-500">
            </div>
            <div class="flex-1">
                <label for="endDate" class="block text-sm font-medium text-gray-900 dark:text-gray-200">Sampai Tanggal</label>
                <input wire:model.live="endDate" type="date" id="endDate"
                    class="mt-1 block w-full rounded-lg border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-gray-500 focus:border-gray-500">
            </div>
        </div>
        <br>
        {{-- Tabel Mutasi --}}
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow p-4 overflow-hidden border border-gray-200 dark:border-gray-700">
            <table class="w-full text-sm text-left">
                <!-- Header -->
                <thead class="bg-gray-100 dark:bg-gray-700 text-gray-900 dark:text-gray-100 uppercase text-xs font-bold tracking-wide">
                    <tr>
                        <th class="px-6 py-3">Tanggal</th>
                        <th class="px-6 py-3">Jenis</th>
                        <th class="px-6 py-3">Keterangan</th>
                        <th class="px-6 py-3 text-right">Masuk</th>
                        <th class="px-6 py-3 text-right">Keluar</th>
                        <th class="px-6 py-3 text-right">Saldo Berjalan</th>
                    </tr>
                </thead>

                <!-- Body -->
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    @php $saldo = 0; @endphp
                    @forelse($mutasi as $row)
                    @php
                    $saldo += $row['masuk'] - $row['keluar'];
                    $badgeClass = match($row['jenis']) {
                    'Deposit' => 'bg-green-100 text-green-700 dark:bg-green-700 dark:text-green-100',
                    'Penarikan' => 'bg-yellow-100 text-yellow-700 dark:bg-yellow-700 dark:text-yellow-100',
                    'Kantin' => 'bg-red-100 text-red-700 dark:bg-red-700 dark:text-red-100',
                    default => 'bg-gray-100 text-gray-700 dark:bg-gray-600 dark:text-gray-200',
                    };
                    @endphp
                    <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 even:bg-gray-50 even:dark:bg-gray-800 transition">
                        <!-- Tanggal -->
                        <td class="px-6 py-4 whitespace-nowrap text-gray-300 dark:text-gray-300">
                            {{ \Illuminate\Support\Carbon::parse($row['tanggal'])->format('d/m/Y H:i') }}
                        </td>

                        <!-- Jenis -->
                        <td class="px-6 py-4">
                            <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $badgeClass }}">
                                {{ $row['jenis'] }}
                            </span>
                        </td>

                        <!-- Keterangan -->
                        <td class="px-6 py-4 text-gray-600 dark:text-gray-400">
                            {{ $row['keterangan'] ?? '-' }}
                        </td>

                        <!-- Masuk -->
                        <td class="px-6 py-4 text-right font-semibold text-green-600 dark:text-green-400">
                            {{ $row['masuk'] > 0 ? 'Rp ' . number_format($row['masuk'], 0, ',', '.') : '-' }}
                        </td>

                        <!-- Keluar -->
                        <td class="px-6 py-4 text-right font-semibold text-red-600 dark:text-red-400">
                            {{ $row['keluar'] > 0 ? 'Rp ' . number_format($row['keluar'], 0, ',', '.') : '-' }}
                        </td>

                        <!-- Saldo -->
                        <td class="px-6 py-4 text-right font-bold text-gray-900 dark:text-white">
                            Rp {{ number_format($saldo, 0, ',', '.') }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-6 text-center text-gray-400 dark:text-gray-500">
                            Belum ada mutasi saldo pada periode ini
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</x-filament::page>