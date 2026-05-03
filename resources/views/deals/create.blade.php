<x-layouts.app title="Новая сделка · CRM Pipeline" page-title="Новая сделка" page-subtitle="Создание коммерческой возможности в воронке">
    <form method="POST" action="{{ route('deals.store') }}" class="crm-panel h-full overflow-hidden p-4">
        @csrf
        @include('deals._form')
    </form>
</x-layouts.app>
