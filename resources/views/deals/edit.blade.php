<x-layouts.app title="Редактирование сделки · CRM Pipeline" page-title="Редактирование сделки" page-subtitle="{{ $deal->company }} · {{ $deal->title }}">
    <form method="POST" action="{{ route('deals.update', $deal) }}" class="crm-panel h-full overflow-hidden p-4">
        @csrf
        @method('PUT')
        @include('deals._form')
    </form>
</x-layouts.app>
