<?php

namespace App\Domain\Accounting\Sync;

use Illuminate\Support\Facades\Log;


class LogLedgerSyncAdapter implements LedgerSyncAdapter
{
    public function pushAccounts(array $accounts): int
    {
        Log::info('ledger sync (log adapter): accounts', ['count' => count($accounts)]);

        return count($accounts);
    }

    public function pushEntries(array $entries): int
    {
        Log::info('ledger sync (log adapter): entries', ['count' => count($entries)]);

        return count($entries);
    }
}
