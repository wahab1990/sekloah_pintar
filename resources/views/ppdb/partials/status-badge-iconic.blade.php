@php
$icons = [
    'baru' => 'alert-circle-outline',
    'proses_verifikasi' => 'sync-outline',
    'tes' => 'create-outline',
    'lulus' => 'checkmark-circle-outline',
    'gagal' => 'close-circle-outline',
    'daftar_ulang' => 'document-text-outline',
    'selesai' => 'ribbon-outline',
];

$colors = [
    'baru' => 'bg-gray-300 text-gray-800',
    'proses_verifikasi' => 'bg-blue-500 text-white',
    'tes' => 'bg-indigo-500 text-white',
    'lulus' => 'bg-emerald-600 text-white',
    'gagal' => 'bg-red-600 text-white',
    'daftar_ulang' => 'bg-orange-500 text-white',
    'selesai' => 'bg-green-700 text-white',
];
@endphp

<span class="inline-flex items-center gap-1 px-2 py-1 rounded-full shadow-sm text-[10px] font-bold {{ $colors[$status] ?? 'bg-gray-400 text-white' }}">
    <ion-icon name="{{ $icons[$status] }}"></ion-icon>
    {{ strtoupper(str_replace('_',' ', $status)) }}
</span>
