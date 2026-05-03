<?php

namespace App\Services;

use App\Enums\DealStage;
use App\Enums\DealStatus;
use App\Enums\LeadStatus;
use App\Models\Deal;
use App\Models\Lead;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class LeadConversionService
{
    public function __construct(
        private readonly ActivityLogger $activityLogger,
        private readonly CrmExportProvider $crmExportProvider,
    ) {}

    /**
     * @param array<string, mixed> $data
     */
    public function convert(Lead $lead, User $user, array $data = []): Deal
    {
        return DB::transaction(function () use ($lead, $user, $data) {
            $deal = Deal::create([
                'title' => $data['title'] ?? ('Сделка: '.$lead->company),
                'company' => $lead->company,
                'contact_name' => $lead->name,
                'amount' => $data['amount'] ?? $lead->estimated_budget,
                'currency' => $data['currency'] ?? 'USD',
                'stage' => DealStage::Incoming,
                'probability' => DealStage::Incoming->defaultProbability(),
                'expected_close_date' => $data['expected_close_date'] ?? now()->addDays(30)->toDateString(),
                'owner_id' => $lead->owner_id,
                'lead_id' => $lead->id,
                'status' => DealStatus::Open,
            ]);

            $oldStatus = $lead->status;
            $lead->forceFill(['status' => LeadStatus::Converted])->save();

            $this->activityLogger->log($user, $lead, 'lead.converted', [
                'from' => $oldStatus->value,
                'deal_id' => $deal->id,
            ]);

            $this->activityLogger->log($user, $deal, 'deal.created_from_lead', [
                'lead_id' => $lead->id,
            ]);

            $this->crmExportProvider->dealEvent($deal, 'created_from_lead');

            return $deal;
        });
    }
}
