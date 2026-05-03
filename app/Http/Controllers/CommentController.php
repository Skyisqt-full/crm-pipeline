<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCommentRequest;
use App\Models\Comment;
use App\Models\Deal;
use App\Models\Lead;
use App\Services\ActivityLogger;
use App\Services\MockNotificationProvider;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Arr;

class CommentController extends Controller
{
    public function store(
        StoreCommentRequest $request,
        string $type,
        int $id,
        ActivityLogger $activityLogger,
        MockNotificationProvider $notificationProvider,
    ): RedirectResponse {
        $commentable = $this->resolveCommentable($type, $id);

        $this->authorize('view', $commentable);

        $comment = $commentable->comments()->create([
            'user_id' => $request->user()->id,
            'body' => $request->validated('body'),
        ]);

        $activityLogger->log($request->user(), $commentable, 'comment.created', [
            'comment_id' => $comment->id,
            'preview' => str(Arr::get($comment->toArray(), 'body'))->limit(120)->toString(),
        ]);
        $notificationProvider->newComment($comment);

        return back()->with('toast', 'Комментарий добавлен.');
    }

    private function resolveCommentable(string $type, int $id): Model
    {
        return match ($type) {
            'lead' => Lead::query()->findOrFail($id),
            'deal' => Deal::query()->findOrFail($id),
            default => abort(404),
        };
    }
}
