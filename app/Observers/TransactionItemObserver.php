<?php

namespace App\Observers;

use App\Models\TransactionItem;

class TransactionItemObserver
{
    public function saved(TransactionItem $item): void
    {
        $this->updateTransactionTotal($item);
    }

    public function deleted(TransactionItem $item): void
    {
        $this->updateTransactionTotal($item);
    }

    protected function updateTransactionTotal(TransactionItem $item): void
    {
        $trx = $item->transaction;
        if ($trx) {
            $trx->total = $trx->items()->sum('subtotal');
            $trx->saveQuietly();
        }
    }
}
