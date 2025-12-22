<?php 

namespace App\Services;

use App\Models\JournalEntry;
use App\Models\JournalEntryLine;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class FinanceService
{
    public static function createJournal(array $data, array $lines): JournalEntry
    {
        return DB::transaction(function () use ($data, $lines) {

            $entry = JournalEntry::create([
                'yayasan_id'   => $data['yayasan_id'],
                'lembaga_id'   => $data['lembaga_id'] ?? null,
                'tanggal'      => $data['tanggal'],
                'nomor'        => $data['nomor'] ?? self::generateNumber(),
                'referensi'    => $data['referensi'] ?? null,
                'sumber'       => $data['sumber'] ?? null,
                'sumber_id'    => $data['sumber_id'] ?? null,
                'deskripsi'    => $data['deskripsi'] ?? null,
                'posted_by'    => $data['posted_by'] ?? auth()->id(),
            ]);

            $debit = 0;
            $kredit = 0;

            foreach ($lines as $line) {
                $d = $line['debit'] ?? 0;
                $k = $line['kredit'] ?? 0;

                JournalEntryLine::create([
                    'journal_entry_id' => $entry->id,
                    'account_id'       => $line['account_id'],
                    'lembaga_id'       => $entry->lembaga_id,
                    'debit'            => $d,
                    'kredit'           => $k,
                    'keterangan'       => $line['keterangan'] ?? null,
                ]);

                $debit  += $d;
                $kredit += $k;
            }

            if ($debit != $kredit) {
                throw new \Exception("Jurnal tidak seimbang");
            }

            $entry->update([
                'total_debit'  => $debit,
                'total_kredit' => $kredit,
            ]);

            return $entry;
        });
    }

    private static function generateNumber()
    {
        return "JUR-" . now()->format('Ymd') . "-" . strtoupper(Str::random(4));
    }
}
