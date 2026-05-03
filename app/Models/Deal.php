<?php

namespace App\Models;

use App\Enums\DealStage;
use App\Enums\DealStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

#[Fillable([
    'title',
    'company',
    'contact_name',
    'amount',
    'currency',
    'stage',
    'probability',
    'expected_close_date',
    'owner_id',
    'lead_id',
    'status',
])]
class Deal extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'stage' => DealStage::class,
            'status' => DealStatus::class,
            'expected_close_date' => 'date',
            'probability' => 'integer',
        ];
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class);
    }

    public function comments(): MorphMany
    {
        return $this->morphMany(Comment::class, 'commentable')->latest();
    }

    public function activities(): HasMany
    {
        return $this->hasMany(ActivityLog::class, 'entity_id')
            ->where('entity_type', self::class)
            ->latest();
    }

    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        if ($user->canManageAllRecords()) {
            return $query;
        }

        return $query->where('owner_id', $user->id);
    }

    public function weightedAmount(): float
    {
        return ((float) $this->amount) * ($this->probability / 100);
    }
}
