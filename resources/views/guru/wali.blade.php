@extends('guru.layout')

@section('content')
<div class="p-4 md:p-6">
    <!-- 🧾 Judul Halaman -->
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-indigo-700 flex items-center gap-2">
            <ion-icon name="clipboard-outline" class="text-indigo-500 text-3xl"></ion-icon>
            Catatan Wali Kelas
        </h2>
        <a href="{{ route('guru.nilai') }}" 
           class="flex items-center gap-1 text-sm text-indigo-600 hover:text-indigo-800 transition">
           <ion-icon name="arrow-back-outline"></ion-icon> Kembali ke Input Nilai
        </a>
    </div>

    <!-- ✅ Notifikasi -->
    @if(session('success'))
        <div class="flex items-center gap-2 p-3 mb-4 text-green-800 bg-green-100 border border-green-200 rounded-lg shadow-sm animate-fade-in">
            <ion-icon name="checkmark-circle-outline" class="text-green-500 text-xl"></ion-icon>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- ⚠️ Jika belum wali kelas -->
    @if(!$kelas)
        <div class="flex items-center gap-2 p-4 bg-yellow-100 border border-yellow-300 text-yellow-800 rounded-lg shadow-sm">
            <ion-icon name="alert-circle-outline" class="text-yellow-500 text-xl"></ion-icon>
            Anda belum terdaftar sebagai <b>Wali Kelas</b>.
        </div>
    @else
        <!-- 🏫 Info Kelas -->
        <div class="bg-indigo-50 border-l-4 border-indigo-400 p-4 mb-5 rounded-md">
            <p class="text-sm text-gray-700 mb-1">
                <b>Kelas:</b> {{ $kelas->nama_kelas }}
            </p>
            <p class="text-sm text-gray-700">
                <b>Jumlah Siswa:</b> {{ $siswas->count() }}
            </p>
        </div>

        <!-- 🧍‍♂️ Tabel Catatan -->
        <form action="{{ route('guru.wali.simpan') }}" method="POST">
            @csrf

            <div class="overflow-x-auto rounded-xl border border-gray-200 shadow-sm">
                <table class="min-w-full text-sm">
                    <thead class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white text-left">
                        <tr>
                            <th class="p-3 w-12 text-center">No</th>
                            <th class="p-3">Nama Siswa</th>
                            <th class="p-3">Catatan Wali Kelas</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 bg-white">
                        @forelse($siswas as $i => $s)
                            <tr class="hover:bg-indigo-50 transition duration-150">
                                <td class="p-3 text-center text-gray-600">{{ $i + 1 }}</td>
                                <td class="p-3 font-medium text-gray-800 whitespace-nowrap">
                                    <div class="flex items-center gap-2">
                                        <ion-icon name="person-circle-outline" class="text-indigo-400 text-lg"></ion-icon>
                                        <span>{{ $s->nama }}</span>
                                    </div>
                                </td>
                                <td class="p-2">
                                    <textarea 
                                        name="catatan[{{ $s->id }}]" 
                                        rows="2" 
                                        class="w-full border border-gray-300 rounded-lg p-2 focus:ring-2 focus:ring-indigo-400 focus:outline-none hover:border-indigo-400 transition text-gray-700"
                                        placeholder="Masukkan catatan perkembangan siswa..."></textarea>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="p-4 text-center text-gray-500 italic">
                                    Tidak ada siswa di kelas ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Tombol Simpan -->
            <div class="mt-6 flex justify-end">
                <button type="submit"
                        class="flex items-center gap-2 bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-medium px-5 py-2 rounded-lg shadow-md hover:shadow-lg hover:-translate-y-0.5 transition-all duration-200">
                    <ion-icon name="save-outline"></ion-icon> Simpan Catatan
                </button>
            </div>
        </form>
    @endif
</div>

<style>
@keyframes fade-in {
    from { opacity: 0; transform: translateY(-5px); }
    to { opacity: 1; transform: translateY(0); }
}
.animate-fade-in { animation: fade-in 0.3s ease-in-out; }
</style>
@endsection
