<x-layouts.app title="Новый лид · CRM Pipeline" page-title="Новый лид" page-subtitle="Создание входящего контакта для отдела продаж">
    <form method="POST" action="{{ route('leads.store') }}" class="crm-panel h-full overflow-hidden p-4">
        @csrf
        @include('leads._form')
    </form>
</x-layouts.app>
