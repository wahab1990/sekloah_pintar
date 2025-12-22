@extends('ortu.layouts.app')

@section('content')
<div class="min-h-screen bg-gradient-to-b from-indigo-50 to-white p-4">

  <!-- 🌟 HEADER -->
  <div class="text-center mb-8">
    <div class="inline-flex items-center justify-center bg-gradient-to-r from-indigo-600 to-purple-600 text-white px-6 py-3 rounded-2xl shadow-lg gap-2">
      <ion-icon name="qr-code-outline" class="text-2xl"></ion-icon>
      <h2 class="text-lg font-bold tracking-wide">Absensi Anak</h2>
    </div>
    <p class="text-sm text-gray-600 mt-3">Pantau kehadiran anak Anda setiap hari</p>
  </div>

  <!-- 👶 PILIH ANAK -->

  <!-- 👤 KARTU INFO SISWA -->
  @if($siswa)
  <div class="p-4 bg-gradient-to-r from-indigo-500 to-purple-600 text-white rounded-xl shadow-lg flex items-center gap-4 mb-6">
    <img src="{{ $siswa->foto ? asset('storage/'.$siswa->foto) : asset('images/user.png') }}"
      class="w-14 h-14 rounded-full object-cover ring-2 ring-white shadow">
    <div>
      <p class="font-bold text-base">{{ $siswa->nama }}</p>
      <p class="text-xs opacity-90">{{ $siswa->kelas->nama_kelas ?? '-' }}</p>
    </div>
  </div>
  @endif

  <!-- 🏫 INFO SEKOLAH & TAHUN AJARAN -->
  <div class="grid grid-cols-3 gap-2 sm:gap-4 mb-5">
    <div class="bg-white/90 p-3 rounded-lg shadow-sm border border-gray-100 text-center">
      <ion-icon name="school-outline" class="text-indigo-500 text-xl mb-0.5"></ion-icon>
      <p class="text-[11px] text-gray-500 leading-tight">Lembaga</p>
      <p class="font-semibold text-[13px] text-gray-800 truncate">{{ $siswa->lembaga->nama ?? '-' }}</p>
    </div>

    <div class="bg-white/90 p-3 rounded-lg shadow-sm border border-gray-100 text-center">
      <ion-icon name="book-outline" class="text-indigo-500 text-xl mb-0.5"></ion-icon>
      <p class="text-[11px] text-gray-500 leading-tight">Tahun Ajaran</p>
      <p class="font-semibold text-[13px] text-gray-800">{{ $tahunAktif->nama ?? '-' }}</p>
    </div>

    <div class="bg-white/90 p-3 rounded-lg shadow-sm border border-gray-100 text-center">
      <ion-icon name="layers-outline" class="text-indigo-500 text-xl mb-0.5"></ion-icon>
      <p class="text-[11px] text-gray-500 leading-tight">Semester</p>
      <p class="font-semibold text-[13px] text-gray-800 capitalize">{{ $tahunAktif->semester ?? '-' }}</p>
    </div>
  </div>

  <!-- 📊 REKAP KEHADIRAN -->
  @if($rekap)
  <div class="grid grid-cols-5 gap-2 text-center mb-4">
    <div class="p-2 bg-green-100 text-green-800 rounded-lg">
      <p class="font-bold text-lg">{{ $rekap->total_hadir ?? 0 }}</p>
      <p class="text-xs">Hadir</p>
    </div>
    <div class="p-2 bg-yellow-100 text-yellow-800 rounded-lg">
      <p class="font-bold text-lg">{{ $rekap->total_terlambat ?? 0 }}</p>
      <p class="text-xs">Terlambat</p>
    </div>
    <div class="p-2 bg-blue-100 text-blue-800 rounded-lg">
      <p class="font-bold text-lg">{{ $rekap->total_izin ?? 0 }}</p>
      <p class="text-xs">Izin</p>
    </div>
    <div class="p-2 bg-gray-100 text-gray-700 rounded-lg">
      <p class="font-bold text-lg">{{ $rekap->total_sakit ?? 0 }}</p>
      <p class="text-xs">Sakit</p>
    </div>
    <div class="p-2 bg-red-100 text-red-800 rounded-lg">
      <p class="font-bold text-lg">{{ $rekap->total_alpha ?? 0 }}</p>
      <p class="text-xs">Alpha</p>
    </div>
  </div>

  <p class="text-center text-sm mt-2 text-gray-600">
    📈 Persentase Kehadiran:
    <span class="font-bold text-indigo-700">{{ $rekap->persentase_kehadiran ?? 0 }}%</span>
  </p>
  @endif


  <!-- 🧾 TABEL ABSENSI -->
  <div class="bg-white rounded-2xl shadow-md overflow-hidden border border-gray-100 mt-5">
    <table class="w-full text-sm">
      <thead class="bg-gradient-to-r from-indigo-600 to-purple-600 text-white">
        <tr>
          <th class="py-3 px-3 text-left font-semibold">Tanggal</th>
          <th class="py-3 px-3 text-center font-semibold">Masuk</th>
          <th class="py-3 px-3 text-center font-semibold">Pulang</th>
          <th class="py-3 px-3 text-center font-semibold">Status</th>
          <th class="py-3 px-3 text-center font-semibold">Terlambat</th>
        </tr>
      </thead>
      <tbody>
        @forelse ($absensis as $absen)
        <tr class="border-b last:border-0 hover:bg-indigo-50 transition">
          <td class="py-2.5 px-3">
            <div class="flex items-center gap-2">
              <ion-icon name="calendar-outline" class="text-indigo-400 text-base"></ion-icon>
              {{ \Carbon\Carbon::parse($absen->tanggal)->translatedFormat('d M Y') }}
            </div>
          </td>
          <td class="py-2.5 px-3 text-center text-gray-700">{{ $absen->jam_masuk ?? '-' }}</td>
          <td class="py-2.5 px-3 text-center text-gray-700">{{ $absen->jam_pulang ?? '-' }}</td>
          <td class="py-2.5 px-3 text-center">
            <span class="px-2 py-1 rounded-full text-xs font-semibold
                @switch($absen->status)
                  @case('hadir') bg-green-100 text-green-700 @break
                  @case('terlambat') bg-yellow-100 text-yellow-700 @break
                  @case('izin') bg-blue-100 text-blue-700 @break
                  @case('sakit') bg-gray-100 text-gray-700 @break
                  @case('alpha') bg-red-100 text-red-700 @break
                  @default bg-gray-100 text-gray-500
                @endswitch">
              {{ ucfirst($absen->status) }}
            </span>
          </td>
          <td class="py-2.5 px-3 text-center text-gray-800 font-semibold">
            @if($absen->terlambat_menit > 0)
            <span class="text-yellow-700">{{ $absen->terlambat_menit }} mnt</span>
            @else
            <span class="text-green-600">-</span>
            @endif
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="5" class="text-center py-5 text-gray-500">
            <ion-icon name="alert-circle-outline" class="text-xl mb-1"></ion-icon><br>
            Belum ada data absensi
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>

</div>
@endsection