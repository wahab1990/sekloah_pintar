@extends('ortu.layouts.app')

@section('title', 'Top Up Saldo')

@section('content')
<div class="p-4">

    <!-- Saldo Anak -->
    <div class="bg-gradient-to-r from-indigo-500 via-blue-500 to-purple-500 text-white rounded-xl shadow p-6 mb-6">
        <p class="text-sm">Saldo Saat Ini</p>
        <h2 class="text-3xl font-bold">Rp {{ number_format($siswa->saldo_tabungan ?? 0,0,',','.') }}</h2>
        <p class="text-sm mt-1">
            {{ $siswa->nama ?? '-' }} ({{ $siswa->kelas->nama_kelas ?? '-' }})
        </p>
    </div>

    <!-- Form Topup -->
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
        <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mb-4">Tambah Saldo</h3>

        {{-- Alert --}}
        @foreach (['success'=>'green','error'=>'red'] as $type=>$color)
        @if(session($type))
        <div class="mb-4 p-3 rounded-lg bg-{{ $color }}-100 text-{{ $color }}-700 dark:bg-{{ $color }}-800 dark:text-{{ $color }}-200">
            {{ session($type) }}
        </div>
        @endif
        @endforeach

        <form id="topupForm" method="POST" action="{{ route('ortu.topup.store') }}" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <!-- Nominal -->
            <div>
                <label class="block text-sm font-medium">Nominal Top Up</label>
                <input type="number" id="amount" name="amount" min="1000" step="1000"
                    value="{{ old('amount') }}"
                    class="w-full mt-1 px-4 py-2 rounded-lg border dark:border-gray-600 bg-gray-50 dark:bg-gray-700 
                    text-gray-800 dark:text-gray-200 focus:ring-2 focus:ring-indigo-500">

                @error('amount')
                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror

                <div class="flex flex-wrap gap-2 mt-3">
                    @foreach([10000,50000,100000,200000] as $nominal)
                    <button type="button"
                        class="px-3 py-1 rounded-lg border border-indigo-400 text-indigo-600 dark:text-indigo-300 text-sm 
                            hover:bg-indigo-50 dark:hover:bg-indigo-900 transition"
                        onclick="document.getElementById('amount').value={{ $nominal }}">
                        Rp {{ number_format($nominal,0,',','.') }}
                    </button>
                    @endforeach
                </div>
            </div>

            <!-- Metode -->
            <div>
                <label class="block text-sm font-medium">Metode Top Up</label>
                <select id="method" name="method"
                    class="w-full mt-1 px-4 py-2 rounded-lg border dark:border-gray-600 bg-gray-50 dark:bg-gray-700 text-gray-800 dark:text-gray-200 focus:ring-2 focus:ring-indigo-500">
                    <option value="">-- Pilih Metode --</option>
                    <option value="manual" {{ old('method')=='manual'?'selected':'' }}>Transfer Manual</option>
                    <option value="tripay" {{ old('method')=='tripay'?'selected':'' }}>Semua Metode Pembayaran (All Channel TRIPAY)</option>
                </select>

                <div id="tripayChannelContainer" class="hidden mt-4">
                    <p class="text-sm font-semibold mb-2 text-gray-700 dark:text-gray-300">Pilih Metode Pembayaran:</p>
                    <div id="tripayChannelList" class="grid grid-cols-2 gap-3">
                        <!-- akan diisi via JS -->
                    </div>
                </div>



            </div>

            <!-- Info Bank Manual -->
            @if($yayasan->bank && $yayasan->no_rekening)
            <div id="bankInfo" class="hidden mt-4 bg-blue-50 dark:bg-gray-700 p-4 rounded-lg shadow">
                <p class="font-semibold">{{ $yayasan->bank }}</p>
                <p class="text-sm">Rek: {{ $yayasan->no_rekening }}<br>a.n. {{ $yayasan->atas_nama }}</p>
                <button type="button" onclick="navigator.clipboard.writeText('{{ $yayasan->no_rekening }}')"
                    class="mt-3 px-3 py-1.5 bg-blue-600 text-white rounded-lg text-sm shadow hover:bg-blue-700 transition">
                    Salin Nomor Rekening
                </button>
            </div>
            @endif

            <!-- Upload Bukti -->
            <div id="proofInput" class="hidden">
                <label class="block text-sm font-medium">Upload Bukti Transfer</label>
                <input type="file" name="proof" accept="image/*"
                    class="w-full mt-1 px-4 py-2 rounded-lg border dark:border-gray-600 bg-gray-50 dark:bg-gray-700 text-gray-800 dark:text-gray-200">
            </div>

            <!-- Keterangan -->
            <div>
                <label class="block text-sm font-medium">Keterangan</label>
                <input type="text" name="keterangan" value="{{ old('keterangan') }}"
                    class="w-full mt-1 px-4 py-2 rounded-lg border dark:border-gray-600 bg-gray-50 dark:bg-gray-700 text-gray-800 dark:text-gray-200">
            </div>
            <div class="mt-3 p-3 bg-gray-100 dark:bg-gray-700 rounded-lg">
                <p class="text-sm text-gray-600 dark:text-gray-300">Total Pembayaran:</p>
                <p id="totalBayar" class="text-xl font-bold text-indigo-600 dark:text-indigo-300">Rp 0</p>
            </div>

            <!-- Submit -->
            <button type="button" id="submitBtn"
                class="w-full py-3 px-4 bg-gradient-to-r from-indigo-500 via-blue-500 to-purple-500 text-white rounded-lg font-semibold shadow hover:scale-105 transition">
                <ion-icon name="wallet-outline" class="inline-block text-xl mr-1"></ion-icon> Lanjut
            </button>

        </form>
    </div>

    <div class="mt-6 text-center">
        <a href="{{ route('ortu.topup.history') }}" class="text-indigo-500 font-medium hover:underline">Lihat Riwayat Top Up</a>
    </div>
</div>
@endsection

@push('scripts')

<script>
    const method = document.getElementById('method');
    const proof = document.getElementById('proofInput');
    const bank = document.getElementById('bankInfo');
    const form = document.getElementById('topupForm');

    const channelContainer = document.getElementById('tripayChannelContainer');
    const channelList = document.getElementById('tripayChannelList');


    function toggle() {
        proof?.classList.toggle('hidden', method.value !== 'manual');
        bank?.classList.toggle('hidden', method.value !== 'manual');

        channelContainer?.classList.toggle('hidden', method.value !== 'tripay');

        if (method.value === 'tripay') {
            loadTripayChannels();
        }
    }

    function loadTripayChannels() {
        let amount = document.getElementById('amount').value || 10000;

        fetch("{{ route('ortu.topup.tripay.channels') }}?amount=" + amount)
            .then(res => res.json())
            .then(data => {
                channelList.innerHTML = "";

                data.paymentChannels.forEach(ch => {
                    channelList.innerHTML += `
                    <label class="group flex flex-col items-center text-center gap-1 w-full p-4 rounded-xl border border-gray-200 dark:border-gray-700 cursor-pointer hover:border-indigo-500 hover:bg-indigo-50 dark:hover:bg-gray-800 transition-all duration-200 shadow-sm hover:shadow-md">

                        <input type="radio" name="channel" value="${ch.paymentMethod}"
                            data-flat="${ch.flat_fee}"
                            data-percent="${ch.percent_fee}"
                            class="hidden peer">

                        <img src="${ch.paymentImage}" class="w-12 h-12 object-contain pointer-events-none mx-auto">
                        

                        <!-- NAMA CHANNEL -->
                        <span class="text-xs font-semibold text-gray-900 dark:text-gray-100 mt-1">
                            ${ch.paymentName}
                        </span>

                        <!-- FEE -->
                        <span class="text-xs text-gray-500 dark:text-gray-400">
                            Fee: Rp ${ch.flat_fee.toLocaleString('id-ID')} + ${ch.percent_fee}%
                        </span>

                    </label>

                `;
                });

                document.querySelectorAll('#tripayChannelList label').forEach(label => {
                    label.addEventListener('click', () => {
                        document.querySelectorAll('#tripayChannelList label')
                            .forEach(l => l.classList.remove('ring-2', 'ring-indigo-500'));
                        label.classList.add('ring-2', 'ring-indigo-500');
                        label.querySelector('input[type="radio"]').checked = true;
                    });
                });

            });
    }

    method.addEventListener('change', toggle);
    document.addEventListener('DOMContentLoaded', toggle);

    document.getElementById('submitBtn').addEventListener('click', () => {
        if (!method.value) return alert("Silakan pilih metode topup.");

        if (method.value === 'tripay') {
            const selected = document.querySelector('input[name="channel"]:checked');
            if (!selected) return alert("Silakan pilih metode pembayaran (channel).");
        }

        form.submit();
    });

    function updateTotal() {
        let amount = parseInt(document.getElementById('amount').value) || 0;
        let selected = document.querySelector('input[name="channel"]:checked');

        if (!selected) {
            document.getElementById('totalBayar').innerText = `Rp ${amount.toLocaleString('id-ID')}`;
            return;
        }

        let flat = parseInt(selected.dataset.flat) || 0;
        let percent = parseFloat(selected.dataset.percent) || 0;

        let fee = flat + (amount * percent / 100);
        let total = amount + fee;

        document.getElementById('totalBayar').innerText = `Rp ${total.toLocaleString('id-ID')}`;
    }

    document.getElementById('amount').addEventListener('input', updateTotal);
    document.addEventListener('change', updateTotal);
</script>
@endpush