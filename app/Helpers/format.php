<?php

use Carbon\Carbon;

if (! function_exists('tgl')) {
    /**
     * Format tanggal: 2025-11-30 → 30 November 2025
     */
    function tgl($tanggal)
    {
        if (!$tanggal) return '-';
        return Carbon::parse($tanggal)->translatedFormat('d F Y');
    }
}

if (! function_exists('tgl_short')) {
    /**
     * Format tanggal singkat: 2025-11-30 → 30/11/2025
     */
    function tgl_short($tanggal)
    {
        if (!$tanggal) return '-';
        return Carbon::parse($tanggal)->format('d/m/Y');
    }
}

if (! function_exists('rupiah')) {
    /**
     * Format rupiah: 1250000 → Rp 1.250.000
     */
    function rupiah($angka)
    {
        return 'Rp ' . number_format($angka ?? 0, 0, ',', '.');
    }
}

if (! function_exists('rupiah_plain')) {
    /**
     * Format hanya angka: 1250000 → 1.250.000
     */
    function rupiah_plain($angka)
    {
        return number_format($angka ?? 0, 0, ',', '.');
    }
}

if (! function_exists('status_label')) {
    /**
     * Format status PPDB untuk teks: lulus → LULUS
     */
    function status_label($status)
    {
        return strtoupper(str_replace('_',' ', $status));
    }
}
