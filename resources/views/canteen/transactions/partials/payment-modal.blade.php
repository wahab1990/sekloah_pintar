<div id="payment-modal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50">
    <div class="bg-white dark:bg-gray-900 rounded-xl shadow-lg w-96 max-w-full p-6 relative">

        {{-- Header --}}
        <h3 class="text-xl font-bold mb-4 text-green-700 dark:text-green-400 flex items-center gap-2">
            <ion-icon name="card-outline" class="text-2xl"></ion-icon>
            Pembayaran
        </h3>

        {{-- Area Scan Kamera --}}
        <div id="reader" class="hidden mt-4 rounded-xl overflow-hidden border border-gray-200 dark:border-gray-700 shadow-sm"></div>

        <button type="button" id="toggle-camera"
            class="w-full mt-3 bg-indigo-600 hover:bg-indigo-700 text-white py-3 rounded-xl text-sm font-semibold shadow-md flex items-center justify-center gap-2 transition">
            <ion-icon name="camera-outline" class="text-lg"></ion-icon>
            <span>Scan dengan Kamera</span>
        </button>

        {{-- Input NIS / Barcode --}}
        <div class="relative mt-4">
            <ion-icon name="qr-code-outline"
                class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-400 text-xl"></ion-icon>
            <input type="text" id="barcode-input"
                class="w-full border border-gray-300 dark:border-gray-700 rounded-xl pl-12 pr-4 py-3 text-sm focus:ring-2 focus:ring-green-500 focus:border-green-500 shadow-sm transition placeholder-gray-400 dark:bg-gray-800 dark:text-gray-200"
                placeholder="Scan barcode atau ketik NIS siswa..." autofocus>
        </div>
        <p id="nis-error" class="hidden text-red-600 text-xs mt-2 flex items-center gap-1">
            <ion-icon name="alert-circle-outline"></ion-icon>
            NIS tidak ditemukan.
        </p>

        {{-- Info Siswa --}}
        <div id="student-info"
            class="hidden mb-4 bg-white dark:bg-gray-800 shadow-md p-4 rounded-xl flex items-center gap-4 border border-gray-200 dark:border-gray-700">
            <img id="student-foto" src="{{ asset('images/default-student.png') }}"
                class="h-14 w-14 rounded-full object-cover border-2 border-green-500 shadow-sm">
            <div class="flex flex-col text-sm">
                <p id="student-nama" class="font-bold text-gray-800 dark:text-gray-200 text-base">-</p>
                <p class="text-gray-600 dark:text-gray-400"><ion-icon name="school-outline" class="text-green-500"></ion-icon> Kelas: <span id="student-kelas">-</span></p>
                <p class="text-gray-600 dark:text-gray-400"><ion-icon name="wallet-outline" class="text-amber-500"></ion-icon> Saldo: <span id="student-balance">Rp 0</span></p>
                <p class="text-gray-600 dark:text-gray-400"><ion-icon name="lock-closed-outline" class="text-indigo-500"></ion-icon> Limit Harian: <span id="student-limit">Rp 0</span></p>
                <p class="text-gray-600 dark:text-gray-400"><ion-icon name="calendar-outline" class="text-purple-500"></ion-icon> Terpakai Hari Ini: <span id="student-today">Rp 0</span></p>
            </div>
        </div>

        {{-- Warning --}}
        <div id="saldo-warning" class="hidden mb-3 text-sm font-semibold flex items-center gap-2 p-3 rounded-lg bg-red-100 dark:bg-red-900 text-red-700 dark:text-red-300 border border-red-300 dark:border-red-700">
            <ion-icon name="alert-circle-outline" class="text-lg"></ion-icon>
            <span>Saldo siswa tidak mencukupi!</span>
        </div>
        <div id="limit-warning" class="hidden mb-3 text-sm font-semibold flex items-center gap-2 p-3 rounded-lg bg-amber-100 dark:bg-amber-900 text-amber-700 dark:text-amber-300 border border-amber-300 dark:border-amber-700">
            <ion-icon name="warning-outline" class="text-lg"></ion-icon>
            <span>Batas transaksi harian telah tercapai.</span>
        </div>

        {{-- PIN --}}
        <div id="pin-section" class="hidden mt-4 bg-white dark:bg-gray-800 p-4 rounded-xl shadow-md">
            <label for="pin-input" class="block text-sm font-semibold mb-2 dark:text-gray-200">Masukkan PIN Siswa</label>
            <input type="password" id="pin-input" maxlength="6"
                class="w-full border rounded-xl px-4 py-2 text-center text-lg tracking-widest font-bold focus:ring-2 focus:ring-green-500 dark:bg-gray-700 dark:border-gray-600 dark:text-gray-100">
            <p id="pin-error" class="hidden text-red-600 text-xs mt-2"></p>
            <div class="grid grid-cols-3 gap-2 mt-4">
                @for ($i = 1; $i <= 9; $i++)
                    <button type="button" onclick="pressKey('{{ $i }}')"
                        class="bg-gray-200 dark:bg-gray-600 hover:bg-gray-300 dark:hover:bg-gray-500 py-3 rounded-lg text-lg font-bold">{{ $i }}</button>
                @endfor
                <button type="button" onclick="clearPin()" class="bg-yellow-400 hover:bg-yellow-500 py-3 rounded-lg font-bold">C</button>
                <button type="button" onclick="pressKey('0')" class="bg-gray-200 dark:bg-gray-600 hover:bg-gray-300 dark:hover:bg-gray-500 py-3 rounded-lg text-lg font-bold">0</button>
                <button type="button" onclick="deleteKey()" class="bg-red-500 hover:bg-red-600 text-white py-3 rounded-lg font-bold">⌫</button>
            </div>
        </div>

        {{-- Tombol Aksi --}}
        <div class="flex justify-between gap-3 mt-6">
            <button type="button" onclick="closePayment()"
                class="w-1/2 flex items-center justify-center gap-2 bg-gray-400 hover:bg-gray-500 text-white py-3 rounded-xl font-semibold shadow-md">
                <ion-icon name="close-circle-outline" class="text-xl"></ion-icon> Batal
            </button>

            <form method="POST" action="{{ route('kantin.transaksi.store') }}" class="w-1/2" id="checkout-form">
                @csrf
                <input type="hidden" name="student_id" id="form-student-id">
                <input type="hidden" name="pin" id="form-student-pin">
                <input type="hidden" name="items" id="form-items">
                <button type="button" id="next-pay"
                    class="w-full flex items-center justify-center gap-2 bg-green-500 hover:bg-green-600 text-white py-3 rounded-xl font-bold shadow-lg">
                    <ion-icon name="cash-outline" class="text-xl"></ion-icon> Bayar
                </button>
                <button type="submit" id="submit-pay"
                    class="hidden w-full flex items-center justify-center gap-2 bg-emerald-500 hover:bg-emerald-600 text-white py-3 rounded-xl font-bold shadow-lg">
                    <ion-icon name="checkmark-done-circle-outline" class="text-xl"></ion-icon> Konfirmasi
                </button>
            </form>
        </div>
    </div>
</div>
