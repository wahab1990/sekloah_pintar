<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Lead;

class LeadFollowup extends Command
{
    protected $signature = 'autopilot:followup';
    protected $description = 'Daftar lead yang perlu follow-up (autopilot)';

    public function handle(): int
    {
        $leads = Lead::query()
            ->whereNotIn('status', ['selesai','batal'])
            ->whereNotNull('followup_berikutnya')
            ->where('followup_berikutnya', '<=', now())
            ->with('pelanggan')
            ->limit(50)
            ->get();

        if ($leads->isEmpty()) {
            $this->info('Tidak ada lead follow-up.');
            return self::SUCCESS;
        }

        foreach ($leads as $lead) {
            $this->line("LEAD #{$lead->id} | {$lead->pelanggan->nama} | status={$lead->status} | followup={$lead->followup_berikutnya}");
        }

        return self::SUCCESS;
    }
}
