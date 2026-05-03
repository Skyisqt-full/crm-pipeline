@php
    $isEdit = $lead->exists;
@endphp

<div class="grid gap-3 md:grid-cols-2 xl:grid-cols-4">
    <div>
        <label class="crm-label" for="name">Имя контакта</label>
        <input id="name" name="name" class="crm-input" value="{{ old('name', $lead->name) }}" required>
        <x-form-error name="name" />
    </div>
    <div>
        <label class="crm-label" for="company">Компания</label>
        <input id="company" name="company" class="crm-input" value="{{ old('company', $lead->company) }}" required>
        <x-form-error name="company" />
    </div>
    <div>
        <label class="crm-label" for="email">Эл. почта</label>
        <input id="email" name="email" type="email" class="crm-input" value="{{ old('email', $lead->email) }}">
        <x-form-error name="email" />
    </div>
    <div>
        <label class="crm-label" for="phone">Телефон</label>
        <input id="phone" name="phone" class="crm-input" value="{{ old('phone', $lead->phone) }}">
        <x-form-error name="phone" />
    </div>
    <div>
        <label class="crm-label" for="source">Источник</label>
        <select id="source" name="source" class="crm-input" required>
            @foreach (['Сайт', 'Рекомендация', 'Соцсеть', 'Партнер', 'Исходящий контакт', 'Конференция'] as $source)
                <option value="{{ $source }}" @selected(old('source', $lead->source) === $source)>{{ $source }}</option>
            @endforeach
        </select>
        <x-form-error name="source" />
    </div>
    <div>
        <label class="crm-label" for="status">Статус</label>
        <select id="status" name="status" class="crm-input" required>
            @foreach ($statuses as $status)
                <option value="{{ $status->value }}" @selected(old('status', $lead->status?->value ?? $lead->status) === $status->value)>{{ $status->label() }}</option>
            @endforeach
        </select>
        <x-form-error name="status" />
    </div>
    <div>
        <label class="crm-label" for="owner_id">Ответственный</label>
        <select id="owner_id" name="owner_id" class="crm-input" required>
            @foreach ($owners as $owner)
                <option value="{{ $owner->id }}" @selected((string) old('owner_id', $lead->owner_id) === (string) $owner->id)>{{ $owner->name }}</option>
            @endforeach
        </select>
        <x-form-error name="owner_id" />
    </div>
    <div>
        <label class="crm-label" for="estimated_budget">Оценочный бюджет</label>
        <input id="estimated_budget" name="estimated_budget" type="number" min="0" step="100" class="crm-input" value="{{ old('estimated_budget', $lead->estimated_budget ?: 0) }}">
        <x-form-error name="estimated_budget" />
    </div>
    <div class="md:col-span-2 xl:col-span-4">
        <label class="crm-label" for="notes">Заметки</label>
        <textarea id="notes" name="notes" rows="2" class="crm-input">{{ old('notes', $lead->notes) }}</textarea>
        <x-form-error name="notes" />
    </div>
</div>

<div class="mt-4 flex items-center justify-end gap-2">
    <a href="{{ $isEdit ? route('leads.show', $lead) : route('leads.index') }}" class="crm-btn-secondary">Отмена</a>
    <button class="crm-btn-primary">{{ $isEdit ? 'Сохранить' : 'Создать лид' }}</button>
</div>
