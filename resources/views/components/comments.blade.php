@props(['commentable', 'comments'])

<div class="crm-panel p-3" x-data="{ open: true }">
    <div class="flex items-center justify-between gap-3">
        <div>
            <h2 class="text-sm font-bold text-crm-text">Комментарии</h2>
            <p class="text-xs text-crm-muted">Лента обсуждения с отделом продаж.</p>
        </div>
        <button class="text-xs font-semibold text-crm-primary" @click="open = !open">Свернуть</button>
    </div>

    @unless (auth()->user()->isReadOnly())
        <form method="POST" action="{{ route('comments.store', [$commentable instanceof \App\Models\Lead ? 'lead' : 'deal', $commentable->id]) }}" class="mt-3">
            @csrf
            <textarea name="body" rows="2" class="crm-input" placeholder="Добавить следующий шаг, риск или итог звонка...">{{ old('body') }}</textarea>
            @error('body')
                <p class="mt-1 text-xs font-semibold text-crm-lost">{{ $message }}</p>
            @enderror
            <div class="mt-2 flex justify-end">
                <button class="crm-btn-primary">Добавить комментарий</button>
            </div>
        </form>
    @else
        <div class="mt-4 rounded-md border border-slate-200 bg-slate-50 px-3 py-2 text-sm text-crm-muted">
            Роль наблюдателя работает только в режиме чтения.
        </div>
    @endunless

    <div x-show="open" x-transition class="mt-3 space-y-2.5">
        @forelse ($comments->take(3) as $comment)
            <div class="flex gap-2.5">
                <div class="flex h-7 w-7 shrink-0 items-center justify-center rounded-md bg-slate-100 text-[11px] font-bold text-crm-primary">
                    {{ str($comment->user->name)->substr(0, 2)->upper() }}
                </div>
                <div class="min-w-0 flex-1 rounded-lg border border-slate-200 bg-white p-2.5">
                    <div class="flex items-center justify-between gap-3">
                        <div class="text-[13px] font-semibold text-crm-text">{{ $comment->user->name }}</div>
                        <div class="text-xs text-crm-muted">{{ $comment->created_at->format('d.m.Y H:i') }}</div>
                    </div>
                    <p class="mt-1 whitespace-pre-line text-[13px] leading-5 text-slate-700">{{ $comment->body }}</p>
                </div>
            </div>
        @empty
            <div class="text-sm text-crm-muted">Комментариев пока нет.</div>
        @endforelse
    </div>
</div>
