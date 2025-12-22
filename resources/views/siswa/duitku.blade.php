<x-siswa.layout title="Pembayaran Melalui DUITKU">
<div class="min-h-screen flex flex-col justify-center items-center p-6 bg-gray-100 dark:bg-gray-900">

    <!-- Card -->
    <div class="bg-white dark:bg-gray-800 shadow-xl rounded-2xl p-6 max-w-md w-full text-center">

        <h2 class="text-lg font-bold text-gray-800 dark:text-gray-200 mb-1">
            Pembayaran Tagihan
        </h2>
        <p class="text-sm text-gray-500 mb-4">{{ $tagihan->kode_tagihan }} - {{ $tagihan->jenis }}</p>

        <h1 class="text-3xl font-extrabold text-[var(--warna-tema)] mb-2">
            Rp {{ number_format($tagihan->jumlah, 0, ',', '.') }}
        </h1>

        <!-- Countdown -->
        <div x-data="{ time: {{ $expired }} }" class="text-sm text-gray-600 dark:text-gray-300 mb-4">
            <span>Link pembayaran berlaku hingga:</span>
            <span class="font-bold text-red-600" x-text="new Date(time * 1000).toLocaleTimeString()"></span>
        </div>

        <!-- Loading Icon -->
        <ion-icon name="time-outline" class="text-[40px] text-[var(--warna-tema)] animate-pulse"></ion-icon>

        <p class="text-xs text-gray-500 mt-2 mb-6 px-4">
            Silakan lanjut ke halaman pembayaran dan pilih metode pembayaran seperti Bank, QRIS, Dana, OVO, Gopay, ShopeePay, Indomaret/Alfamart.
        </p>

        <!-- Buttons -->
        <div class="flex flex-col gap-2">
            <a href="{{ $link }}" target="_blank"
                class="bg-[var(--warna-tema)] text-white px-4 py-3 rounded-lg text-sm font-semibold shadow hover:opacity-90 active:scale-95 transition">
                Buka Halaman Pembayaran
            </a>

            <button onclick="navigator.clipboard.writeText('{{ $link }}'); this.innerText='Tautan Disalin ✅';"
                class="border border-[var(--warna-tema)] text-[var(--warna-tema)] px-4 py-2 rounded-lg text-xs font-semibold hover:bg-[var(--warna-tema)]/10 transition">
                Salin Link Pembayaran
            </button>
        </div>
    </div>


    <!-- Icon List -->
    <div class="mt-6 grid grid-cols-5 gap-3 opacity-90">
        <img src="https://seeklogo.com/images/Q/qris-logo-353B94D159-seeklogo.com.png" class="h-6 opacity-80">
        <img src="https://seeklogo.com/images/D/dana-logo-8B6CDAA6C2-seeklogo.com.png" class="h-6 opacity-80">
        <img src="https://seeklogo.com/images/O/ovo-logo-9BC06CE43E-seeklogo.com.png" class="h-6 opacity-80">
        <img src="https://seeklogo.com/images/G/gopay-logo-AF49B3A50E-seeklogo.com.png" class="h-6 opacity-80">
        <img src="https://seeklogo.com/images/S/shopeepay-logo-066258C025-seeklogo.com.png" class="h-6 opacity-80">
    </div>

</div>
</x-siswa.layout>
