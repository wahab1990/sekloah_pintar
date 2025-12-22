<?php

use App\Models\Setting;

if (!function_exists('aktif_tahun_ajaran_id')) {
    function aktif_tahun_ajaran_id(): ?int
    {
        $lembagaId = session('lembaga_id');
        return Setting::where('lembaga_id', $lembagaId)->value('tahun_ajaran_aktif_id');
    }
}

if (!function_exists('aktif_semester')) {
    function aktif_semester(): int
    {
        $lembagaId = session('lembaga_id');
        return Setting::where('lembaga_id', $lembagaId)->value('semester_aktif') ?? 1;
    }
}
