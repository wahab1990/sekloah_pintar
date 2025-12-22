<x-filament::page>
    <div class="space-y-6">

        <!-- FILTER -->
        <div class="p-5 rounded-xl bg-white dark:bg-gray-900 
                    border border-gray-200 dark:border-gray-700 shadow-sm">
            <h2 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-3">
                Buku Kas
            </h2>
            <div>
                {{ $this->form }}
            </div>
        </div>

        <!-- SALDO AWAL -->
        <div class="p-4 rounded-xl bg-gray-50 dark:bg-gray-800/60 
                    border border-gray-200 dark:border-gray-700">
            <p class="text-sm text-gray-700 dark:text-gray-300">
                <span class="font-semibold">Saldo Awal:</span>
                Rp {{ number_format($this->getSaldoAwal(), 0, ',', '.') }}
            </p>
        </div>

        <!-- TABEL TRANSAKSI -->
        <div class="p-5 rounded-xl bg-white dark:bg-gray-900 
                    border border-gray-200 dark:border-gray-700 shadow-sm">

            <h3 class="text-md font-semibold text-gray-800 dark:text-gray-100 mb-3">
                Daftar Transaksi Kas
            </h3>

            <table class="w-full text-sm">
                <thead class="bg-gray-100 dark:bg-gray-800">
                    <tr class="border-b border-gray-200 dark:border-gray-700">
                        <th class="py-2 px-2 text-left font-semibold text-gray-700 dark:text-gray-300">Tanggal</th>
                        <th class="py-2 px-2 text-left font-semibold text-gray-700 dark:text-gray-300">Lembaga</th>
                        <th class="py-2 px-2 text-left font-semibold text-gray-700 dark:text-gray-300">Kategori</th>
                        <th class="py-2 px-2 text-left font-semibold text-gray-700 dark:text-gray-300">Keterangan</th>
                        <th class="py-2 px-2 text-right font-semibold text-gray-700 dark:text-gray-300">Masuk</th>
                        <th class="py-2 px-2 text-right font-semibold text-gray-700 dark:text-gray-300">Keluar</th>
                    </tr>
                </thead>

                <tbody>
                    @php
                        $saldoBerjalan = $this->getSaldoAwal();
                    @endphp

                    @forelse($this->getKas() as $row)
                        @php
                            $masuk  = $row->tipe === 'masuk'  ? $row->nominal : 0;
                            $keluar = $row->tipe === 'keluar' ? $row->nominal : 0;
                            $saldoBerjalan += $masuk - $keluar;
                        @endphp

                        <tr class="border-b border-gray-200 dark:border-gray-700
                                   hover:bg-gray-50 dark:hover:bg-gray-800 transition">
                            <td class="py-2 px-2 text-gray-800 dark:text-gray-200">
                                {{ \Carbon\Carbon::parse($row->tanggal)->format('d/m/Y H:i') }}
                            </td>
                            <td class="py-2 px-2 text-gray-800 dark:text-gray-300">
                                {{ $row->lembaga->nama ?? '-' }}
                            </td>
                            <td class="py-2 px-2 text-gray-800 dark:text-gray-300">
                                {{ $row->kategori ?? '-' }}
                            </td>
                            <td class="py-2 px-2 text-gray-800 dark:text-gray-300">
                                {{ $row->deskripsi ?? '-' }}
                            </td>
                            <td class="py-2 px-2 text-right text-green-600 dark:text-green-400">
                                {{ $masuk > 0 ? number_format($masuk, 0, ',', '.') : '-' }}
                            </td>
                            <td class="py-2 px-2 text-right text-red-600 dark:text-red-400">
                                {{ $keluar > 0 ? number_format($keluar, 0, ',', '.') : '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-4 text-center text-gray-500 dark:text-gray-400">
                                Tidak ada transaksi pada periode ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- SALDO AKHIR -->
        <div class="p-4 rounded-xl bg-gray-50 dark:bg-gray-800/60 
                    border border-gray-200 dark:border-gray-700">
            <p class="text-sm text-gray-700 dark:text-gray-300">
                <span class="font-semibold">Saldo Akhir:</span>
                Rp {{ number_format($this->getSaldoAkhir(), 0, ',', '.') }}
            </p>
        </div>
    </div>
</x-filament::page>
