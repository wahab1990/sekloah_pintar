<x-siswa.layout title="QRIS Pembayaran">
    <div class="bg-white rounded-2xl shadow-xl border border-gray-100 p-6 text-center fade-in">
        <ion-icon name="qr-code-outline" class="text-[var(--warna-tema)] text-5xl mb-3"></ion-icon>
        <h2 class="text-lg font-bold text-gray-800">QRIS Pembayaran Tagihan</h2>
        <p class="text-sm text-gray-500 mt-1">
            Silakan scan kode QR di bawah ini untuk menyelesaikan pembayaran.
        </p>

        <div class="mt-5">
            <img src="{{ $qris_url }}" alt="QRIS" class="w-60 h-60 mx-auto rounded-xl border shadow-md">
        </div>

        <p class="text-xs text-gray-500 mt-3">
            Gunakan aplikasi bank atau e-wallet (Dana, OVO, Gopay, dll)
        </p>

        <div class="mt-4 flex justify-center gap-3">
            <a href="{{ $qris_url }}" download="QRIS-{{ $tagihan->kode_tagihan }}.png"
               class="bg-[var(--warna-tema)] text-white px-4 py-2 rounded-lg text-xs font-semibold flex items-center gap-2 hover:opacity-90">
                <ion-icon name="download-outline"></ion-icon> Unduh QRIS
            </a>

            <a href="{{ route('siswa.pembayaran.show', $tagihan->id) }}"
               class="bg-gray-200 text-gray-800 px-4 py-2 rounded-lg text-xs font-semibold flex items-center gap-2 hover:bg-gray-300">
                <ion-icon name="arrow-back-outline"></ion-icon> Kembali
            </a>
        </div>
    </div>
</x-siswa.layout>
