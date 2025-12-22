<?php

namespace App\Services;

use App\Models\JournalEntry;
use App\Models\JournalEntryLine;
use Illuminate\Support\Facades\DB;

class JurnalService
{
    public static function buat(array $data, array $lines)
    {
        return DB::transaction(function () use ($data, $lines) {

            self::hapusIfExist($data['jenis'], $data['referensi_id']);

            $kode = self::generateKode();

            $entry = JournalEntry::create([
                'yayasan_id'   => 1,
                'lembaga_id'   => $data['lembaga_id'],
                'tanggal'      => $data['tanggal'] ?? now()->toDateString(),
                'kode'         => $kode,
                'jenis'        => $data['jenis'],
                'referensi_id' => $data['referensi_id'],
                'keterangan'   => $data['keterangan'] ?? '-',
            ]);

            // VALIDASI
            $totalDebit  = collect($lines)->sum('debit');
            $totalKredit = collect($lines)->sum('kredit');

            if ($totalDebit != $totalKredit) {
                throw new \Exception("Jurnal tidak balance!");
            }

            foreach ($lines as $line) {
                if (empty($line['account_id'])) {
                    throw new \Exception("Account ID tidak boleh NULL!");
                }

                JournalEntryLine::create([
                    'journal_entry_id' => $entry->id,
                    'account_id'       => $line['account_id'],
                    'debit'            => $line['debit'] ?? 0,
                    'kredit'           => $line['kredit'] ?? 0,
                ]);
            }

            return $entry;
        });
    }


    public static function hapusIfExist(string $jenis, int $referensiId)
    {
        $entries = JournalEntry::where('jenis', $jenis)
            ->where('referensi_id', $referensiId)
            ->get();

        foreach ($entries as $entry) {
            $entry->lines()->delete();
            $entry->delete();
        }
    }


    public static function generateKode()
    {
        $prefix = 'JU-' . now()->format('Ymd') . '-';

        $last = JournalEntry::where('kode', 'LIKE', "{$prefix}%")
            ->orderBy('kode', 'desc')
            ->first();

        $next = $last ? intval(substr($last->kode, -4)) + 1 : 1;

        return $prefix . str_pad($next, 4, '0', STR_PAD_LEFT);
    }
}
