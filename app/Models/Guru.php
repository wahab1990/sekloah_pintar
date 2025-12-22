<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Guru extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'gurus';

    protected $fillable = [
        'lembaga_id',
        'jabatan_id',
        'nama',
        'email',
        'nip',
        'nuptk',
        'password',
        'telepon',
        'alamat',
        'foto',
        'status',
        'jenis_tugas',
        'tipe_kepegawaian',
        'kode_guru',
        'last_login_at',
        'is_guru_mapel',
        'is_wali_kelas',
        'is_guru_ekskul',
        'is_guru_tahfidz',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = [
        'last_login_at'  => 'datetime',
        'is_guru_mapel'  => 'boolean',
        'is_wali_kelas'  => 'boolean',
        'is_guru_ekskul' => 'boolean',
        'is_guru_tahfidz' => 'boolean',
    ];

    /* ======================== RELATIONSHIP ======================== */

    public function lembaga()
    {
        return $this->belongsTo(Lembaga::class);
    }

    public function jabatan()
    {
        return $this->belongsTo(Jabatan::class);
    }
    public function mapels()
    {
        return $this->belongsToMany(Mapel::class, 'guru_mapel', 'guru_id', 'mapel_id')
            ->withTimestamps();
    }

    // 🔗 Banyak Kelas yang diajar guru (pivot guru_kelas)
    public function kelasMengajar()
    {
        return $this->belongsToMany(Kelas::class, 'guru_kelas', 'guru_id', 'kelas_id')
            ->withTimestamps();
    }

    // 🔗 Banyak Ekstrakurikuler yang dibina (pivot guru_ekstrakurikuler)
    public function ekstrakurikulers()
    {
        return $this->belongsToMany(Ekstrakurikuler::class, 'guru_ekstrakurikuler', 'guru_id', 'ekstrakurikuler_id')
            ->withTimestamps();
    }
    // Wali Kelas
    public function kelasWali()
    {
        return $this->hasOne(Kelas::class, 'guru_id');
    }

    public function tahfidzSantri()
{
    return $this->belongsToMany(
        \App\Models\Siswa::class,
        'guru_siswa_tahfidz',
        'guru_id',
        'siswa_id'
    )->withPivot(['catatan'])
     ->withTimestamps();
}

    /* ======================== PERMISSIONS HELPER ======================== */

    public function isGuruMapel(): bool
    {
        return $this->is_guru_mapel;
    }

    public function isWaliKelas(): bool
    {
        return $this->is_wali_kelas || $this->kelasWali()->exists();
    }

    public function isGuruEkskul(): bool
    {
        return $this->is_guru_ekskul;
    }

    public function isGuruTahfidz(): bool
    {
        return $this->is_guru_tahfidz || $this->tahfidzSantri()->exists();
    }

    /* ======================== ACCESSOR ======================== */

    public function getNamaMapelAttribute(): ?string
    {
        return $this->mapelKelas->first()->nama_mapel ?? null;
    }

    /* ======================== MUTATOR & EVENT ======================== */

    public function setPasswordAttribute($value)
    {
        if (filled($value)) {
            $this->attributes['password'] =
                str_starts_with($value, '$2y$') ? $value : bcrypt($value);
        }
    }

    protected static function booted()
    {
        static::creating(function ($guru) {
            if (empty($guru->kode_guru)) {
                $guru->kode_guru = 'G' . str_pad((Guru::max('id') + 1), 5, '0', STR_PAD_LEFT);
            }
        });

        static::saving(function ($guru) {
            // Set lembaga otomatis saat user lembaga input
            if (auth()->user()?->isAdminLembaga() && empty($guru->lembaga_id)) {
                $guru->lembaga_id = auth()->user()->lembaga_id;
            }

            // Jangan regenerate kode kalau sudah ada
            if (empty($guru->kode_guru)) {
                // Ambil kode guru terakhir, contoh: G00021
                $lastCode = Guru::whereNotNull('kode_guru')
                    ->orderBy('kode_guru', 'desc')
                    ->value('kode_guru');

                if ($lastCode) {
                    // Ambil angka saja, misal '00021'
                    $number = intval(substr($lastCode, 1));
                    $next = $number + 1;
                } else {
                    $next = 1;
                }

                $guru->kode_guru = 'G' . str_pad($next, 5, '0', STR_PAD_LEFT);
            }


            // Guru formal otomatis jadi guru mapel
            if ($guru->jenis_tugas === 'guru_formal') {
                $guru->is_guru_mapel = true;
            }
        });
    }
}
