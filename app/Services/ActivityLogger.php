<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class ActivityLogger
{
    /**
     * @param array<string, mixed> $payload
     */
    public function log(?User $user, Model $entity, string $action, array $payload = []): ActivityLog
    {
        return ActivityLog::create([
            'user_id' => $user?->id,
            'entity_type' => $entity::class,
            'entity_id' => $entity->getKey(),
            'action' => $action,
            'payload' => $payload,
        ]);
    }
}
