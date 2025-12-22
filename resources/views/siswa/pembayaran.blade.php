<x-siswa.layout title="Pembayaran Tagihan">
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>

    {{-- ========================================================= --}}
    {{-- 🔔 TOAST NOTIFICATION --}}
    {{-- ========================================================= --}}
    @if(session('success') || session('error'))
    <div x-data="{ show: true }"
        x-show="show"
        x-init="setTimeout(() => show = false, 3500)"
        x-transition
        class="fixed top-5 left-1/2 -translate-x-1/2 z-50">
        <div class="flex items-center gap-3 px-4 py-3 rounded-xl shadow-lg text-white"
            style="background-color: {{ session('error') ? '#dc2626' : 'var(--warna-tema)' }};">
            <ion-icon name="{{ session('error') ? 'alert-circle-outline' : 'checkmark-circle-outline' }}" class="text-xl"></ion-icon>
            <span class="text-sm font-medium">{{ session('success') ?? session('error') }}</span>
        </div>
    </div>
    @endif


    {{-- ========================================================= --}}
    {{-- 🧾 HEADER INFO TAGIHAN --}}
    {{-- ========================================================= --}}
    <section class="bg-white rounded-2xl shadow-xl border border-gray-100 p-5 mb-6 fade-in">
        <div class="flex justify-between items-start mb-3">
            <div class="flex items-center gap-3">
                <div class="bg-[var(--warna-tema)]/10 p-3 rounded-xl">
                    <ion-icon name="card-outline" class="text-[var(--warna-tema)] text-xl"></ion-icon>
                </div>
                <div>
                    <h2 class="text-base font-bold text-gray-800">{{ $tagihan->jenis ?? 'Tagihan Sekolah' }}</h2>
                    <p class="text-xs text-gray-500 mt-0.5">Kode: {{ $tagihan->kode_tagihan }}</p>
                </div>
            </div>

            <span class="px-3 py-1 rounded-full text-[11px] font-semibold
                {{ $tagihan->status == 'lunas'
                    ? 'bg-green-100 text-green-700 border border-green-200'
                    : ($tagihan->status == 'menunggu'
                        ? 'bg-yellow-100 text-yellow-700 border border-yellow-200'
                        : 'bg-red-100 text-red-700 border border-red-200') }}">
                {{ ucfirst($tagihan->status) }}
            </span>
        </div>

        {{-- Info dasar --}}
        <div class="grid grid-cols-2 gap-4 text-sm text-gray-600 border-t border-gray-200 pt-3">
            <div>
                <p>Periode</p>
                <p class="font-semibold text-gray-800">{{ $tagihan->periode }}</p>
            </div>
            <div>
                <p>Tanggal Tagih</p>
                <p class="font-semibold text-gray-800">
                    {{ \Carbon\Carbon::parse($tagihan->tanggal_tagih)->translatedFormat('d M Y') }}
                </p>
            </div>
        </div>

        {{-- Jumlah dan progress --}}
        <div class="mt-4 bg-gray-50 rounded-xl p-4 text-center border border-gray-100">
            <p class="text-sm text-gray-500">Jumlah Tagihan</p>
            <h1 class="text-3xl font-extrabold text-[var(--warna-tema)] mt-1">
                Rp {{ number_format($tagihan->jumlah, 0, ',', '.') }}
            </h1>

            @if($tagihan->dibayar > 0)
            <p class="text-xs text-gray-500 mt-1">
                Sudah dibayar:
                <span class="font-semibold text-green-600">Rp {{ number_format($tagihan->dibayar, 0, ',', '.') }}</span>
            </p>
            <p class="text-xs text-gray-500">
                Sisa tagihan:
                <span class="font-semibold text-red-600">Rp {{ number_format($tagihan->jumlah - $tagihan->dibayar, 0, ',', '.') }}</span>
            </p>
            @endif
        </div>

        @php
        $progress = $tagihan->jumlah > 0 ? round(($tagihan->dibayar / $tagihan->jumlah) * 100) : 0;
        $color = $progress >= 100 ? 'bg-green-500' : ($progress >= 50 ? 'bg-yellow-400' : 'bg-red-500');
        @endphp
        <div class="mt-4">
            <div class="w-full bg-gray-200 rounded-full h-3 overflow-hidden">
                <div class="{{ $color }} h-3 transition-all duration-500" style="width: {{ $progress }}%"></div>
            </div>
            <div class="text-xs text-gray-500 mt-1 text-right">{{ $progress }}% Terbayar</div>
        </div>
    </section>

    {{-- ========================================================= --}}
    {{-- 💳 FORM PEMBAYARAN --}}
    {{-- ========================================================= --}}
    @if($tagihan->status != 'lunas')
    <form method="POST"
        action="{{ route('siswa.pembayaran.store', $tagihan->id) }}"
        enctype="multipart/form-data"
        x-data="{ metode: '{{ old('metode') ?? 'transfer' }}' }"
        class="bg-white shadow-xl border border-gray-100 rounded-2xl p-5 fade-in space-y-6">

        @csrf

        {{-- NOMINAL --}}
        <div>
            <label class="text-sm font-medium text-gray-700">Nominal Pembayaran</label>
            <div class="relative">
                <span class="absolute left-3 top-2 text-gray-500 text-sm">Rp</span>

                <input
                    type="text"
                    id="jumlahDisplay"
                    inputmode="numeric"
                    class="pl-8 w-full border border-gray-300 rounded-lg p-2 text-sm focus:ring-2 focus:ring-[var(--warna-tema)] focus:outline-none"
                    placeholder="Masukkan nominal pembayaran..."
                    value="{{ number_format(old('jumlah', $tagihan->jumlah - $tagihan->dibayar), 0, ',', '.') }}">

                {{-- Input hidden untuk nilai asli (angka tanpa titik) --}}
                <input
                    type="hidden"
                    name="jumlah"
                    id="jumlah"
                    value="{{ old('jumlah', $tagihan->jumlah - $tagihan->dibayar) }}">
            </div>

            <script>
                document.addEventListener("DOMContentLoaded", () => {
                    const displayInput = document.getElementById('jumlahDisplay');
                    const hiddenInput = document.getElementById('jumlah');

                    function formatRupiah(angka) {
                        let numberString = angka.replace(/[^\d]/g, '');
                        let split = numberString.split(',');
                        let sisa = split[0].length % 3;
                        let rupiah = split[0].substr(0, sisa);
                        let ribuan = split[0].substr(sisa).match(/\d{3}/gi);

                        if (ribuan) {
                            let separator = sisa ? '.' : '';
                            rupiah += separator + ribuan.join('.');
                        }

                        return rupiah ? rupiah : '';
                    }

                    displayInput.addEventListener('input', (e) => {
                        let angka = e.target.value.replace(/[^\d]/g, '');
                        e.target.value = formatRupiah(angka);
                        hiddenInput.value = angka; // nilai asli tanpa titik
                    });
                });
            </script>

            <div class="flex justify-between mt-1 text-xs text-gray-600">
                <span>Total: <b>Rp {{ number_format($tagihan->jumlah, 0, ',', '.') }}</b></span>
                <span>Sisa: <b class="text-red-600">Rp {{ number_format($tagihan->jumlah - $tagihan->dibayar, 0, ',', '.') }}</b></span>
            </div>
            <p class="text-[11px] text-gray-500 mt-1">*Nominal tidak boleh melebihi sisa tagihan.</p>
        </div>

        {{-- PILIH METODE --}}
        <h3 class="text-gray-800 font-semibold text-base flex items-center gap-2">
            <ion-icon name="cash-outline" class="text-[var(--warna-tema)] text-xl"></ion-icon> Pilih Metode Pembayaran
        </h3>

        <div class="space-y-3">
            {{-- TRANSFER --}}
            <label class="flex items-center justify-between p-3 border rounded-xl cursor-pointer hover:bg-gray-50"
                @click="metode='transfer'">
                <div class="flex items-center gap-3">
                    <ion-icon name="swap-horizontal-outline" class="text-[var(--warna-tema)] text-xl"></ion-icon>
                    <span class="text-sm text-gray-700">Transfer Manual (Verifikasi)</span>
                </div>
                <input type="radio" name="metode" value="transfer" x-model="metode" class="accent-[var(--warna-tema)] w-4 h-4">
            </label>

            {{-- ALL CHANNEL DUITKU --}}
            <label class="flex items-center justify-between p-3 border rounded-xl cursor-pointer hover:bg-gray-50"
                @click="metode='all'">
                <div class="flex items-center gap-3">
                    <ion-icon name="globe-outline" class="text-[var(--warna-tema)] text-xl"></ion-icon>
                    <span class="text-sm text-gray-700">Semua Metode Pembayaran (All Channel DUITKU)</span>
                </div>
                <input type="radio" name="metode" value="all" x-model="metode" class="accent-[var(--warna-tema)] w-4 h-4">
                <script>
                    document.addEventListener("DOMContentLoaded", () => {
                        const displayInput = document.getElementById('jumlahDisplay');
                        const hiddenInput = document.getElementById('jumlah');

                        function formatRupiah(angka) {
                            let numberString = angka.replace(/[^\d]/g, '');
                            let split = numberString.split(',');
                            let sisa = split[0].length % 3;
                            let rupiah = split[0].substr(0, sisa);
                            let ribuan = split[0].substr(sisa).match(/\d{3}/gi);

                            if (ribuan) {
                                let separator = sisa ? '.' : '';
                                rupiah += separator + ribuan.join('.');
                            }

                            return rupiah ? rupiah : '';
                        }

                        displayInput.addEventListener('input', (e) => {
                            let angka = e.target.value.replace(/[^\d]/g, '');
                            e.target.value = formatRupiah(angka);
                            hiddenInput.value = angka; // nilai asli tanpa titik

                            // 🔔 Beritahu Alpine untuk hitung ulang total
                            window.dispatchEvent(new CustomEvent('jumlah-updated'));
                        });
                    });
                </script>

            </label>
        </div>

        {{-- TRANSFER MANUAL --}}
        <div x-show="metode==='transfer'" class="mt-3 border-t pt-4 text-sm text-gray-700 space-y-3" x-transition>
            <h4 class="font-semibold mb-1 flex items-center gap-1 text-[var(--warna-tema)]">
                <ion-icon name="business-outline"></ion-icon> Informasi Rekening Sekolah
            </h4>
            <div
                x-data="{ copied: false }"
                class="bg-gray-50 border border-gray-200 rounded-xl p-4 text-xs leading-relaxed shadow-inner">

                <p class="flex items-center gap-2">
                    <ion-icon name="home-outline"></ion-icon>
                    <b>Bank:</b> {{ $yayasan->bank ?? '-' }}
                </p>

                <div class="flex items-center justify-between gap-2 mt-1">
                    <p class="flex items-center gap-2">
                        <ion-icon name="card-outline"></ion-icon>
                        <b>No. Rekening:</b>
                        <span id="noRek">{{ $yayasan->no_rekening ?? '-' }}</span>
                    </p>
                    <button
                        @click="navigator.clipboard.writeText('{{ $yayasan->no_rekening ?? '-' }}'); copied = true; setTimeout(() => copied = false, 2000);"
                        class="flex items-center gap-1 bg-[var(--warna-tema)] text-white px-2 py-1 rounded-md text-[10px] font-medium shadow hover:opacity-90 active:scale-95 transition">
                        <ion-icon name="copy-outline" class="text-xs"></ion-icon>
                        <span x-text="copied ? 'Disalin' : 'Salin'"></span>
                    </button>
                </div>

                <p class="flex items-center gap-2 mt-1">
                    <ion-icon name="person-outline"></ion-icon>
                    <b>Atas Nama:</b> {{ $yayasan->atas_nama ?? '-' }}
                </p>


                <p class="mt-3 text-center text-gray-500 italic">
                    {{ $yayasan->catatan_rekening ?? '-' }}
                </p>

            </div>


            <div>
                <label class="text-sm font-medium text-gray-700 mt-2 flex items-center gap-1">
                    <ion-icon name="image-outline" class="text-[var(--warna-tema)]"></ion-icon>
                    Upload Bukti Transfer
                </label>
                <input type="file" name="bukti_transfer"
                    class="mt-1 w-full text-sm border border-gray-300 rounded-lg p-2 focus:ring-2 focus:ring-[var(--warna-tema)] focus:outline-none">
                <p class="text-[11px] text-gray-500 mt-1">Format: JPG, PNG, maksimal 2 MB.</p>
            </div>
        </div>

        {{-- ALL CHANNEL DUITKU --}}
        <div x-show="metode==='all'" x-cloak
            x-data="{
    channels: [],
    selected: null,
    baseAmount: Number(document.getElementById('jumlah').value || 0),
    feeValue: 0,
    totalBayar: Number(document.getElementById('jumlah').value || 0),

    formatRp(n){
        return 'Rp ' + (Number(n||0)).toLocaleString('id-ID');
    },

    computeFeeFor(ch){
        const feeNum = Number(ch?.totalFee ?? ch?.local_fee ?? 0);
        const type   = ch?.feeType || ch?.local_fee_type || 'fixed';

        if (type === 'percent') {
            return Math.round((feeNum/100) * this.baseAmount);
        }
        return feeNum; // fixed
    },

    recalc(){
        this.baseAmount = Number(document.getElementById('jumlah').value || 0);

        if (this.selected) {
            const ch = this.channels.find(c => c.paymentMethod === this.selected);
            this.feeValue   = this.computeFeeFor(ch);
            this.totalBayar = this.baseAmount + this.feeValue;
        } else {
            this.feeValue   = 0;
            this.totalBayar = this.baseAmount;
        }
    },

    selectChannel(ch){
        this.selected = ch.paymentMethod;
        this.$refs.channel.value = ch.paymentMethod;
        this.recalc();
    }
}"
            x-init="
    // Load channel pertama kali
    fetch('{{ route('siswa.duitku.channels', $tagihan->id) }}?amount=' + (document.getElementById('jumlah').value || 0))
        .then(res => res.json())
        .then(data => { channels = data.paymentFee || []; });

    // Dengarkan event update nominal
    window.addEventListener('jumlah-updated', () => {
        // Jika butuh refresh daftar channel berdasarkan amount (optional):
        fetch('{{ route('siswa.duitku.channels', $tagihan->id) }}?amount=' + (document.getElementById('jumlah').value || 0))
            .then(res => res.json())
            .then(data => { channels = data.paymentFee || []; });

        $data.recalc();
    });
"

            class="mt-5 border-t pt-4 space-y-4">

            <h4 class="text-sm font-semibold text-gray-700">Pilih Metode Pembayaran</h4>

            {{-- LIST CHANNEL --}}
            <div class="grid grid-cols-2 gap-3">
                <template x-for="ch in channels" :key="ch.paymentMethod">
                    <label
                        @click="selectChannel(ch)"
                        class="cursor-pointer border rounded-xl p-3 flex items-center gap-2 transition hover:bg-gray-50"
                        :class="selected === ch.paymentMethod
                    ? 'border-[var(--warna-tema)] ring-1 ring-[var(--warna-tema)] bg-[var(--warna-tema)]/10'
                    : 'border-gray-200'">

                        {{-- Logo --}}
                        <img :src="ch.local_image ?? ch.paymentImage" class="w-9 h-9 rounded border border-gray-200">

                        <div class="flex-1 text-left text-xs leading-tight">
                            {{-- Nama Channel --}}
                            <p class="font-semibold text-gray-800" x-text="ch.local_name ?? ch.paymentName"></p>

                            {{-- Biaya Layanan (dinamis ikut nominal) --}}
                            <p class="text-[11px]"
                                :class="(computeFeeFor(ch) > 0) ? 'text-red-600' : 'text-green-600'">
                                <span x-text="
                                    ch.feeType === 'percent'
                                    ? ch.totalFee + '% (~' + formatRp(Math.round((ch.totalFee/100)*baseAmount)) + ')'
                                    : (ch.totalFee > 0 ? formatRp(ch.totalFee) : 'Gratis')
                                "></span>
                            </p>

                        </div>

                        {{-- Radio --}}
                        <input type="radio" name="channel" :value="ch.paymentMethod" class="accent-[var(--warna-tema)] w-4 h-4">
                    </label>
                </template>
            </div>

            {{-- TOTAL BAYAR (muncul jika channel dipilih) --}}
            <div x-show="selected" x-cloak class="mt-4 p-4 bg-gray-50 border border-gray-200 rounded-xl space-y-1 text-sm text-gray-700">
                <div class="flex justify-between">
                    <span>Nominal Pembayaran</span>
                    <span class="font-semibold text-gray-800" x-text="formatRp(baseAmount)"></span>
                </div>

                <div class="flex justify-between">
                    <span>Biaya Layanan</span>
                    <span class="font-semibold text-red-600" x-text="feeValue === 0 ? 'Gratis' : formatRp(feeValue)"></span>
                </div>

                <hr>

                <div class="flex justify-between text-base font-bold">
                    <span>Total Bayar</span>
                    <span class="text-[var(--warna-tema)]" x-text="formatRp(totalBayar)"></span>
                </div>

                {{-- Hidden field untuk dikirim ke controller --}}
                <input type="hidden" name="fee" :value="feeValue">
                <input type="hidden" name="total_bayar" :value="totalBayar">
            </div>

            {{-- Hidden untuk channel terpilih --}}
            <input type="hidden" name="channel" x-ref="channel">
        </div>


        {{-- CATATAN --}}
        <textarea name="catatan" rows="2"
            class="w-full border rounded-lg p-2 text-sm"
            placeholder="Catatan (Opsional)..."></textarea>

        {{-- TOMBOL --}}
        <button type="submit"
            class="w-full py-3 rounded-lg text-white font-semibold shadow-lg active:scale-95 transition"
            style="background-color: var(--warna-tema);">
            Konfirmasi Pembayaran
        </button>

    </form>

    @else
    <div class="bg-green-50 border border-green-200 text-green-700 rounded-2xl p-6 text-center fade-in">
        <ion-icon name="checkmark-circle-outline" class="text-4xl mb-2 text-green-500"></ion-icon>
        <h3 class="font-bold text-green-800">Tagihan Sudah Lunas</h3>
    </div>
    @endif

</x-siswa.layout>