<x-siswa.layout title="Daftar Tagihan">
    {{-- HEADER --}}
    <div class="flex justify-between items-center mb-6">
        <div>
            <h2 class="text-lg font-extrabold text-gray-800 flex items-center gap-2">
                <ion-icon name="wallet-outline" class="text-[var(--warna-tema)] text-2xl"></ion-icon>
                Daftar Tagihan
            </h2>
            <p class="text-xs text-gray-500 mt-1">Cek dan kelola seluruh tagihan sekolah kamu di sini.</p>
        </div>
        <div class="rounded-xl bg-[var(--warna-tema)]/10 px-3 py-1 text-[10px] text-[var(--warna-tema)] font-semibold uppercase">
            {{ now()->translatedFormat('F Y') }}
        </div>
    </div>

    @forelse ($tagihan as $item)
        @php
            $status = strtolower($item->status ?? 'belum_bayar');
            $badge = match ($status) {
                'lunas' => 'bg-green-100 text-green-700 border border-green-200',
                'menunggu', 'parsial', 'cicilan' => 'bg-yellow-100 text-yellow-700 border border-yellow-200',
                default => 'bg-red-100 text-red-700 border border-red-200',
            };

            $icon = match (strtolower($item->jenis ?? '')) {
                'spp' => 'school-outline',
                'kegiatan' => 'calendar-outline',
                'daftar ulang' => 'refresh-outline',
                default => 'document-text-outline',
            };

            $sisa = max(0, ($item->jumlah ?? 0) - ($item->dibayar ?? 0));
            $progress = $item->jumlah > 0 ? round(($item->dibayar / $item->jumlah) * 100) : 0;
            $color = $progress >= 100 ? 'bg-green-500' : ($progress >= 50 ? 'bg-yellow-400' : 'bg-red-500');
        @endphp

        {{-- CARD --}}
        <div
            class="group bg-white rounded-2xl shadow-sm border border-gray-100 p-4 mb-4 
                   hover:shadow-xl hover:-translate-y-1 transition-all duration-300">
            <div class="flex justify-between items-start gap-3">
                {{-- KIRI --}}
                <div class="flex items-start gap-3">
                    <div class="bg-[var(--warna-tema)]/10 p-3 rounded-xl flex items-center justify-center">
                        <ion-icon name="{{ $icon }}" class="text-[var(--warna-tema)] text-2xl"></ion-icon>
                    </div>

                    <div class="text-sm leading-tight">
                        <h3 class="font-bold text-gray-800">
                            {{ $item->jenis ?? 'Tagihan Sekolah' }}
                        </h3>
                        <p class="text-xs text-gray-500 mt-0.5 flex items-center gap-1">
                            <ion-icon name="calendar-outline" class="text-gray-400"></ion-icon>
                            {{ \Carbon\Carbon::parse($item->tanggal_tagih)->translatedFormat('d M Y') }}
                        </p>
                        <p class="text-xs text-gray-500 flex items-center gap-1">
                            <ion-icon name="time-outline" class="text-gray-400"></ion-icon>
                            Periode: <span class="font-medium text-gray-700 ml-1">{{ $item->periode }}</span>
                        </p>

                        <div class="mt-2 space-y-0.5">
                            <p class="text-xs text-gray-500">Total:
                                <span class="font-bold text-gray-800">
                                    Rp {{ number_format($item->jumlah, 0, ',', '.') }}
                                </span>
                            </p>
                            <p class="text-xs text-gray-500">Sudah Dibayar:
                                <span class="font-semibold text-green-600">
                                    Rp {{ number_format($item->dibayar ?? 0, 0, ',', '.') }}
                                </span>
                            </p>
                            <p class="text-xs text-gray-500">Sisa Tagihan:
                                <span class="font-semibold text-red-600">
                                    Rp {{ number_format($sisa, 0, ',', '.') }}
                                </span>
                            </p>
                        </div>
                    </div>
                </div>

                {{-- STATUS --}}
                <div class="text-right flex flex-col items-end">
                    <span class="px-3 py-1 rounded-full text-[11px] font-semibold {{ $badge }}">
                        {{ ucfirst($item->status ?? 'Belum Bayar') }}
                    </span>

                    {{-- Tombol Aksi --}}
                    @if(strtolower($item->status) !== 'lunas')
                        <a href="{{ route('siswa.pembayaran.show', $item->id) }}"
                           class="mt-3 bg-[var(--warna-tema)] text-white px-4 py-1.5 rounded-lg text-xs font-medium 
                                  hover:opacity-90 active:scale-95 transition-all flex items-center gap-1">
                            <ion-icon name="card-outline" class="text-sm"></ion-icon>
                            Bayar
                        </a>
                    @else
                        <a href="{{ route('siswa.pembayaran.show', $item->id) }}"
                           class="mt-3 bg-gray-100 text-gray-700 px-4 py-1.5 rounded-lg text-xs font-medium 
                                  hover:bg-gray-200 active:scale-95 transition-all flex items-center gap-1">
                            <ion-icon name="eye-outline" class="text-sm"></ion-icon>
                            Lihat
                        </a>
                    @endif
                </div>
            </div>

            {{-- Progress Bar --}}
            <div class="mt-3">
                <div class="w-full bg-gray-200 rounded-full h-2.5 overflow-hidden">
                    <div class="{{ $color }} h-2.5 transition-all duration-500" style="width: {{ $progress }}%"></div>
                </div>
                <div class="flex justify-between text-[11px] text-gray-500 mt-1">
                    <span>{{ $progress }}% Terbayar</span>
                    <span class="italic">
                        {{ $item->total_cicilan > 1 ? 'Cicilan ke-' . ceil($progress / (100 / $item->total_cicilan)) : '' }}
                    </span>
                </div>
            </div>
        </div>
    @empty
        {{-- KOSONG --}}
        <div class="bg-white shadow-md rounded-2xl p-8 text-center text-gray-500 border border-gray-100">
            <ion-icon name="checkmark-done-outline" class="text-4xl mb-2 text-gray-400"></ion-icon>
            <p class="font-medium text-sm">Tidak ada tagihan untuk saat ini 🎉</p>
        </div>
    @endforelse
</x-siswa.layout>
