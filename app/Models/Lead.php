<?php

namespace App\Models;

use App\Enums\LeadStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

#[Fillable([
    'name',
    'company',
    'phone',
    'email',
    'source',
    'status',
    'owner_id',
    'estimated_budget',
    'notes',
])]
class Lead extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'status' => LeadStatus::class,
            'estimated_budget' => 'decimal:2',
        ];
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function deals(): HasMany
    {
        return $this->hasMany(Deal::class);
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
}
