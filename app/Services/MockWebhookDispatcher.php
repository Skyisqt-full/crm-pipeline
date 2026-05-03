<?php

namespace App\Services;

use App\Enums\DealStage;
use App\Models\Deal;
use Illuminate\Support\Facades\Log;

class MockWebhookDispatcher
{
    public function stageChanged(Deal $deal, DealStage $from, DealStage $to): void
    {
        Log::info('mock.webhook.deal_stage_changed', [
            'deal_id' => $deal->id,
            'from' => $from->value,
            'to' => $to->value,
            'endpoint' => 'https://sandbox.example.local/crm/stage-changed',
        ]);
    }
}
