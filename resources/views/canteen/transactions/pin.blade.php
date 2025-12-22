@extends('layouts.canteen')

@section('content')
<div class="max-w-md mx-auto bg-white shadow-lg rounded-xl p-6 text-center">
    <h2 class="text-xl font-bold text-green-700 mb-2">🔒 Konfirmasi Pembayaran</h2>
    <p class="text-sm text-gray-600 mb-4">Masukkan PIN untuk siswa <strong>{{ $siswa->nama }}</strong></p>

    {{-- Saldo + Total --}}
    <div class="bg-gray-50 rounded-lg p-3 mb-4 text-left text-sm">
        <p><strong>Saldo:</strong> Rp {{ number_format($siswa->saldo_tabungan,0,',','.') }}</p>
        <p><strong>Total Belanja:</strong> Rp {{ number_format($total,0,',','.') }}</p>
    </div>

    {{-- Input PIN hidden --}}
    <input type="password" id="pin-input" name="pin" maxlength="6"
        class="w-full border rounded-lg px-3 py-2 text-center text-xl tracking-widest mb-3" readonly>

    {{-- Keypad --}}
    <div class="grid grid-cols-3 gap-4 mb-4">
        @for ($i = 1; $i <= 9; $i++)
            <button onclick="pressKey('{{ $i }}')" class="bg-gray-200 py-4 rounded-lg text-xl font-bold hover:bg-gray-300">
                {{ $i }}
            </button>
        @endfor
        <button onclick="clearPin()" class="bg-red-400 text-white py-4 rounded-lg text-xl font-bold hover:bg-red-500">C</button>
        <button onclick="pressKey('0')" class="bg-gray-200 py-4 rounded-lg text-xl font-bold hover:bg-gray-300">0</button>
        <button onclick="deleteKey()" class="bg-yellow-400 py-4 rounded-lg text-xl font-bold hover:bg-yellow-500">⌫</button>
    </div>

    {{-- Form submit --}}
    <form method="POST" action="{{ route('kantin.transaksi.confirm') }}">
        @csrf
        <input type="hidden" name="siswa_id" value="{{ $siswa->id }}">
        <input type="hidden" name="items" value="{{ json_encode($items) }}">
        <input type="hidden" name="total" value="{{ $total }}">
        <input type="hidden" name="pin" id="form-pin">
        <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white py-3 rounded-lg font-bold text-lg">
            ✅ Konfirmasi
        </button>
    </form>
</div>

<script>
function pressKey(num) {
    let pinInput = document.getElementById('pin-input');
    if (pinInput.value.length < 6) {
        pinInput.value += num;
        document.getElementById('form-pin').value = pinInput.value;
    }
}
function deleteKey() {
    let pinInput = document.getElementById('pin-input');
    pinInput.value = pinInput.value.slice(0, -1);
    document.getElementById('form-pin').value = pinInput.value;
}
function clearPin() {
    document.getElementById('pin-input').value = "";
    document.getElementById('form-pin').value = "";
}
</script>
@endsection
