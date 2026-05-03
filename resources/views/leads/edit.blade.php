<x-layouts.app title="Редактирование лида · CRM Pipeline" page-title="Редактирование лида" page-subtitle="{{ $lead->company }} · {{ $lead->name }}">
    <form method="POST" action="{{ route('leads.update', $lead) }}" class="crm-panel h-full overflow-hidden p-4">
        @csrf
        @method('PUT')
        @include('leads._form')
    </form>
</x-layouts.app>
