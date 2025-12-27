<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Models\Invoice;

class ExpireInvoices extends Command
{
    protected $signature = 'invoice:expire';
    protected $description = 'Expire invoice yang melewati jatuh tempo';

    public function handle()
    {
        $expiredInvoices = Invoice::where('status', 'menunggu')
            ->whereNotNull('jatuh_tempo')
            ->where('jatuh_tempo', '<', now())
            ->with('pesanan')
            ->get();

        if ($expiredInvoices->isEmpty()) {
            $this->info('Tidak ada invoice expired');
            return 0;
        }

        DB::transaction(function () use ($expiredInvoices) {

            foreach ($expiredInvoices as $invoice) {

                // update invoice
                $invoice->update([
                    'status' => 'batal',
                ]);

                // update pesanan
                if ($invoice->pesanan) {
                    $invoice->pesanan->update([
                        'status' => 'batal',
                    ]);
                }
            }
        });

        $this->info("Expired {$expiredInvoices->count()} invoice");

        return 0;
    }
}
