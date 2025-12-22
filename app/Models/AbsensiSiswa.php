<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class AbsensiSiswa extends Model
{
    use HasFactory;

    protected $table = 'absensi_siswas';

    protected $fillable = [
        'siswa_id',
        'lembaga_id',
        'tahun_ajaran_id',
        'semester',
        'tanggal',
        'jam_masuk',
        'jam_pulang',
        'status',
        'terlambat_menit',
        'keterangan',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    // 🧭 Relasi ke siswa
    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }

    // 🏫 Relasi ke lembaga
    public function lembaga()
    {
        return $this->belongsTo(Lembaga::class);
    }

    // 📅 Relasi ke tahun ajaran
    public function tahunAjaran()
    {
        return $this->belongsTo(TahunAjaran::class);
    }

    // 🕒 Aksesors untuk format jam & tanggal
    public function getTanggalFormattedAttribute()
    {
        return $this->tanggal
            ? Carbon::parse($this->tanggal)->translatedFormat('d F Y')
            : '-';
    }

    public function getJamMasukFormattedAttribute()
    {
        return $this->jam_masuk
            ? Carbon::parse($this->jam_masuk)->format('H:i')
            : '-';
    }

    public function getJamPulangFormattedAttribute()
    {
        return $this->jam_pulang
            ? Carbon::parse($this->jam_pulang)->format('H:i')
            : '-';
    }

    // 🎯 Status warna (opsional, buat tampilan di Filament)
    public function getStatusBadgeColorAttribute()
    {
        return match ($this->status) {
            'hadir'        => 'success',
            'terlambat'    => 'warning',
            'pulang_awal'  => 'info',
            'izin'         => 'gray',
            'alpha'        => 'danger',
            default        => 'secondary',
        };
    }

    // 🔔 Kirim notifikasi WA otomatis setelah absensi
    protected static function booted()
    {
        static::created(function ($record) {
            $siswa = $record->siswa;
            $waliHp = $siswa->waliSantri->no_hp ?? $siswa->no_hp ?? null;

            // 🕒 Status & keterlambatan
            $status = strtoupper($record->status);
            $terlambatText = $record->terlambat_menit > 0
                ? "Terlambat {$record->terlambat_menit} menit"
                : "Tepat waktu";

            // 🧾 Pesan WhatsApp ke wali santri
            if ($waliHp) {
                $pesan =
                    "📚 *Absensi Siswa*\n" .
                    "Nama : *{$siswa->nama}*\n" .
                    "Kelas : *" . ($siswa->kelas?->nama_kelas ?? '-') . "*\n" .
                    "Tanggal : " . \Carbon\Carbon::parse($record->tanggal)->translatedFormat('d F Y') . "\n" .
                    "Status : *{$status}*\n" .
                    "Waktu Masuk : " . ($record->jam_masuk ?? '-') . "\n" .
                    "Waktu Pulang : " . ($record->jam_pulang ?? '-') . "\n" .
                    "Keterangan : {$terlambatText}\n\n" .
                    "Terima kasih 🙏";

                if (class_exists(\App\Helpers\Fonnte::class)) {
                    \App\Helpers\Fonnte::send($waliHp, $pesan);
                }
            }

            // 📊 Update Rekap Harian per Lembaga
            $rekapLembaga = \App\Models\AbsensiSiswa::query()
                ->selectRaw("
                SUM(status = 'hadir' OR status = 'terlambat') as hadir,
                SUM(status = 'terlambat') as terlambat,
                SUM(status = 'izin') as izin,
                SUM(status = 'sakit') as sakit,
                SUM(status = 'alpha') as alpha
            ")
                ->where('tanggal', $record->tanggal)
                ->where('lembaga_id', $record->lembaga_id)
                ->where('tahun_ajaran_id', $record->tahun_ajaran_id)
                ->first();

            if ($rekapLembaga) {
                \App\Models\RekapAbsensi::updateOrCreate(
                    [
                        'lembaga_id' => $record->lembaga_id,
                        'tahun_ajaran_id' => $record->tahun_ajaran_id,
                        'tanggal' => $record->tanggal,
                    ],
                    [
                        'hadir' => $rekapLembaga->hadir ?? 0,
                        'terlambat' => $rekapLembaga->terlambat ?? 0,
                        'izin' => $rekapLembaga->izin ?? 0,
                        'sakit' => $rekapLembaga->sakit ?? 0,
                        'alpha' => $rekapLembaga->alpha ?? 0,
                    ]
                );
            }

            // 📈 Update Rekap Per Siswa (per tahun ajaran & semester)
            $rekapSiswa = \App\Models\AbsensiSiswa::query()
                ->selectRaw("
                    SUM(status = 'hadir' OR status = 'terlambat') as total_hadir,
                    SUM(status = 'terlambat') as total_terlambat,
                    SUM(status = 'izin') as total_izin,
                    SUM(status = 'sakit') as total_sakit,
                    SUM(status = 'alpha') as total_alpha
                ")
                ->where('siswa_id', $record->siswa_id)
                ->where('tahun_ajaran_id', $record->tahun_ajaran_id)
                ->where('semester', $record->semester)
                ->first();

            if ($rekapSiswa) {
                $totalHari =
                    ($rekapSiswa->total_hadir ?? 0) +
                    ($rekapSiswa->total_terlambat ?? 0) +
                    ($rekapSiswa->total_izin ?? 0) +
                    ($rekapSiswa->total_sakit ?? 0) +
                    ($rekapSiswa->total_alpha ?? 0);

                // ✅ Terlambat dihitung sebagai hadir juga
                $totalKehadiran = ($rekapSiswa->total_hadir ?? 0) + ($rekapSiswa->total_terlambat ?? 0);
                $persentase = $totalHari > 0 ? round(($totalKehadiran / $totalHari) * 100, 2) : 0;

                \App\Models\RekapAbsensiSiswa::updateOrCreate(
                    [
                        'siswa_id' => $record->siswa_id,
                        'tahun_ajaran_id' => $record->tahun_ajaran_id,
                        'semester' => $record->semester,
                    ],
                    [
                        'lembaga_id' => $record->lembaga_id,
                        'total_hadir' => $rekapSiswa->total_hadir ?? 0,
                        'total_terlambat' => $rekapSiswa->total_terlambat ?? 0,
                        'total_izin' => $rekapSiswa->total_izin ?? 0,
                        'total_sakit' => $rekapSiswa->total_sakit ?? 0,
                        'total_alpha' => $rekapSiswa->total_alpha ?? 0,
                        'persentase_kehadiran' => $persentase,
                    ]
                );
            }
        });
    }
}
