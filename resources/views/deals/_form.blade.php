@php
    $isEdit = $deal->exists;
@endphp

<div class="grid gap-3 md:grid-cols-2 xl:grid-cols-4">
    <div class="md:col-span-2">
        <label class="crm-label" for="title">Название сделки</label>
        <input id="title" name="title" class="crm-input" value="{{ old('title', $deal->title) }}" required>
        <x-form-error name="title" />
    </div>
    <div>
        <label class="crm-label" for="company">Компания</label>
        <input id="company" name="company" class="crm-input" value="{{ old('company', $deal->company) }}" required>
        <x-form-error name="company" />
    </div>
    <div>
        <label class="crm-label" for="contact_name">Имя контакта</label>
        <input id="contact_name" name="contact_name" class="crm-input" value="{{ old('contact_name', $deal->contact_name) }}" required>
        <x-form-error name="contact_name" />
    </div>
    <div>
        <label class="crm-label" for="amount">Сумма</label>
        <input id="amount" name="amount" type="number" min="0" step="100" class="crm-input" value="{{ old('amount', $deal->amount ?: 0) }}" required>
        <x-form-error name="amount" />
    </div>
    <div>
        <label class="crm-label" for="currency">Валюта</label>
        <input id="currency" name="currency" maxlength="3" class="crm-input uppercase" value="{{ old('currency', $deal->currency ?: 'USD') }}" required>
        <x-form-error name="currency" />
    </div>
    <div>
        <label class="crm-label" for="stage">Стадия</label>
        <select id="stage" name="stage" class="crm-input" required>
            @foreach ($stages as $stage)
                <option value="{{ $stage->value }}" @selected(old('stage', $deal->stage?->value ?? $deal->stage) === $stage->value)>{{ $stage->label() }}</option>
            @endforeach
        </select>
        <x-form-error name="stage" />
    </div>
    <div>
        <label class="crm-label" for="status">Статус</label>
        <select id="status" name="status" class="crm-input" required>
            @foreach ($statuses as $status)
                <option value="{{ $status->value }}" @selected(old('status', $deal->status?->value ?? $deal->status) === $status->value)>{{ $status->label() }}</option>
            @endforeach
        </select>
        <x-form-error name="status" />
    </div>
    <div>
        <label class="crm-label" for="probability">Вероятность</label>
        <input id="probability" name="probability" type="number" min="0" max="100" class="crm-input" value="{{ old('probability', $deal->probability ?? 10) }}" required>
        <x-form-error name="probability" />
    </div>
    <div>
        <label class="crm-label" for="expected_close_date">Плановая дата закрытия</label>
        <input id="expected_close_date" name="expected_close_date" type="date" class="crm-input" value="{{ old('expected_close_date', $deal->expected_close_date?->toDateString()) }}">
        <x-form-error name="expected_close_date" />
    </div>
    <div>
        <label class="crm-label" for="owner_id">Ответственный</label>
        <select id="owner_id" name="owner_id" class="crm-input" required>
            @foreach ($owners as $owner)
                <option value="{{ $owner->id }}" @selected((string) old('owner_id', $deal->owner_id) === (string) $owner->id)>{{ $owner->name }}</option>
            @endforeach
        </select>
        <x-form-error name="owner_id" />
    </div>
    <div>
        <label class="crm-label" for="lead_id">Связанный лид</label>
        <select id="lead_id" name="lead_id" class="crm-input">
            <option value="">Без связанного лида</option>
            @foreach ($leads as $lead)
                <option value="{{ $lead->id }}" @selected((string) old('lead_id', $deal->lead_id) === (string) $lead->id)>{{ $lead->company }} · {{ $lead->name }}</option>
            @endforeach
        </select>
        <x-form-error name="lead_id" />
    </div>
</div>

<div class="mt-4 flex items-center justify-end gap-2">
    <a href="{{ $isEdit ? route('deals.show', $deal) : route('deals.index') }}" class="crm-btn-secondary">Отмена</a>
    <button class="crm-btn-primary">{{ $isEdit ? 'Сохранить' : 'Создать сделку' }}</button>
</div>
