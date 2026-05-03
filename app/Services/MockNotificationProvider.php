<?php

namespace App\Services;

use App\Models\Comment;
use App\Models\Lead;
use Illuminate\Support\Facades\Log;

class MockNotificationProvider
{
    public function newLead(Lead $lead): void
    {
        Log::info('mock.notification.new_lead', [
            'lead_id' => $lead->id,
            'owner_id' => $lead->owner_id,
            'channel' => 'sandbox',
        ]);
    }

    public function newComment(Comment $comment): void
    {
        Log::info('mock.notification.new_comment', [
            'comment_id' => $comment->id,
            'commentable' => $comment->commentable_type,
            'commentable_id' => $comment->commentable_id,
            'channel' => 'sandbox',
        ]);
    }
}
