<?php

namespace App\Services;

use App\Enums\DealStage;
use App\Enums\DealStatus;
use App\Models\Deal;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Collection as BaseCollection;

class PipelineService
{
    public function __construct(
        private readonly ActivityLogger $activityLogger,
        private readonly MockWebhookDispatcher $webhookDispatcher,
        private readonly CrmExportProvider $crmExportProvider,
    ) {}

    /**
     * @return BaseCollection<string, array{stage: DealStage, deals: Collection<int, Deal>, count: int, amount: float}>
     */
    public function boardFor(User $user): BaseCollection
    {
        $deals = Deal::query()
            ->visibleTo($user)
            ->with('owner')
            ->orderByDesc('amount')
            ->get()
            ->groupBy(fn (Deal $deal) => $deal->stage->value);

        return collect(DealStage::cases())->mapWithKeys(function (DealStage $stage) use ($deals) {
            $stageDeals = $deals->get($stage->value, collect());

            return [
                $stage->value => [
                    'stage' => $stage,
                    'deals' => $stageDeals,
                    'count' => $stageDeals->count(),
                    'amount' => (float) $stageDeals->sum('amount'),
                ],
            ];
        });
    }

    public function moveStage(Deal $deal, DealStage $stage, User $user): Deal
    {
        $from = $deal->stage;

        if ($from === $stage) {
            return $deal;
        }

        $deal->forceFill([
            'stage' => $stage,
            'probability' => $stage->defaultProbability(),
            'status' => match ($stage) {
                DealStage::Won => DealStatus::Won,
                DealStage::Lost => DealStatus::Lost,
                default => DealStatus::Open,
            },
        ])->save();

        $this->activityLogger->log($user, $deal, 'deal.stage_changed', [
            'from' => $from->value,
            'to' => $stage->value,
            'probability' => $deal->probability,
        ]);

        $this->webhookDispatcher->stageChanged($deal, $from, $stage);
        $this->crmExportProvider->dealEvent($deal, 'stage_changed');

        return $deal->refresh();
    }
}
