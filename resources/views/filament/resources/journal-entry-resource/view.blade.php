@php
    use App\Filament\Resources\JournalEntryResource;
@endphp

<x-filament::page>

    <div class="space-y-6">

        <!-- HEADER CARD -->
        <div class="p-5 bg-white dark:bg-gray-900 rounded-xl border-gray-200 dark:border-gray-700">

            <h2 class="text-xl font-bold text-gray-800 dark:text-gray-100">
                Detail Jurnal — {{ $record->kode }}
            </h2>

            <div class="mt-2 text-sm text-gray-600 dark:text-gray-300 leading-relaxed">
                <p>
                    <span class="font-semibold">Tanggal:</span>
                    {{ \Carbon\Carbon::parse($record->tanggal)->translatedFormat('d F Y') }}
                </p>
                <p>
                    <span class="font-semibold">Yayasan:</span> {{ $record->yayasan->nama }}
                </p>
                <p>
                    <span class="font-semibold">Lembaga:</span> {{ $record->lembaga->nama }}
                </p>

                @if($record->keterangan)
                <p class="mt-2">
                    <span class="font-semibold">Keterangan:</span><br>
                    {{ $record->keterangan }}
                </p>
                @endif
            </div>
        </div>



        <!-- TABLE LINES -->
        <div class="p-5 bg-white dark:bg-gray-900 rounded-xl border-gray-200 dark:border-gray-700">

            <h3 class="text-md font-semibold text-gray-800 dark:text-gray-100 mb-3">
                Detail Transaksi
            </h3>

            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-200 dark:border-gray-700 
                               bg-gray-100 dark:bg-gray-800">
                        <th class="py-2 px-2 text-left font-semibold">Akun</th>
                        <th class="py-2 px-2 text-right font-semibold">Debit</th>
                        <th class="py-2 px-2 text-right font-semibold">Kredit</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($record->lines as $line)
                        <tr class="border-gray-200 dark:border-gray-700
                                   hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                            <td class="py-2 px-2">
                                <span class="font-semibold text-gray-700 dark:text-gray-200">
                                    {{ $line->account->kode }}
                                </span>
                                — 
                                <span class="text-gray-800 dark:text-gray-300">
                                    {{ $line->account->nama }}
                                </span>
                            </td>

                            <td class="py-2 px-2 text-right">
                                {{ $line->debit > 0 
                                    ? 'Rp ' . number_format($line->debit,0,',','.') 
                                    : '-' 
                                }}
                            </td>

                            <td class="py-2 px-2 text-right">
                                {{ $line->kredit > 0 
                                    ? 'Rp ' . number_format($line->kredit,0,',','.') 
                                    : '-' 
                                }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>


            <!-- TOTAL (GREY ONLY, NO COLOR INDICATOR) -->
            @php
                $totalDebit = $record->lines->sum('debit');
                $totalKredit = $record->lines->sum('kredit');
            @endphp

            <div class="mt-4 p-4 border-gray-300 dark:border-gray-700
                        bg-gray-50 dark:bg-gray-800 text-gray-700 dark:text-gray-200">

                <div class="space-y-1">
                    <p><b>Total Debit:</b> Rp {{ number_format($totalDebit, 0, ',', '.') }}</p>
                    <p><b>Total Kredit:</b> Rp {{ number_format($totalKredit, 0, ',', '.') }}</p>
                    <p><b>Status:</b> 
                        {{ $totalDebit === $totalKredit ? 'Balance' : 'Tidak Balance' }}
                    </p>
                </div>

            </div>

        </div>



        <!-- BUTTON BACK -->
        <div class="text-right">
            <a 
                href="{{ JournalEntryResource::getUrl('index') }}"
                class="inline-flex items-center px-4 py-2 rounded-lg
                       bg-gray-800 text-white hover:bg-gray-700
                       dark:bg-gray-700 dark:hover:bg-gray-600
                       transition font-medium shadow-sm">
                ← Kembali
            </a>
        </div>

    </div>

</x-filament::page>
