<?php

namespace App\Services;

use App\Models\Deal;
use Illuminate\Support\Facades\Log;

class CrmExportProvider
{
    public function dealEvent(Deal $deal, string $event): void
    {
        Log::info('mock.crm_export.deal_event', [
            'event' => $event,
            'deal_id' => $deal->id,
            'amount' => $deal->amount,
            'stage' => $deal->stage->value,
            'status' => $deal->status->value,
        ]);
    }
}
