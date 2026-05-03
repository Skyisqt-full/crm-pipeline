@php
    $navItems = [
        ['route' => 'dashboard', 'label' => 'Панель', 'icon' => 'grid'],
        ['route' => 'leads.index', 'label' => 'Лиды', 'icon' => 'users'],
        ['route' => 'deals.index', 'label' => 'Сделки', 'icon' => 'briefcase'],
        ['route' => 'pipeline.index', 'label' => 'Воронка', 'icon' => 'kanban'],
    ];
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'CRM Pipeline' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-screen overflow-hidden bg-crm-bg font-sans">
    <div
        x-data="{ sidebarOpen: false, toast: @js(session('toast')) }"
        x-init="if (toast) setTimeout(() => toast = null, 3200)"
        class="h-screen overflow-hidden"
    >
        <div x-show="sidebarOpen" x-transition.opacity class="fixed inset-0 z-30 bg-slate-900/30 lg:hidden" @click="sidebarOpen = false"></div>

        <aside
            class="fixed inset-y-0 left-0 z-40 flex w-56 -translate-x-full flex-col border-r border-crm-border bg-crm-bg px-3 py-3 lg:translate-x-0"
            :class="{ 'translate-x-0': sidebarOpen }"
        >
            <div class="mb-4 flex items-center gap-3 px-2">
                <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-crm-primary text-sm font-bold text-white">CP</div>
                <div>
                    <div class="text-sm font-bold text-crm-text">CRM Pipeline</div>
                    <div class="text-xs text-crm-muted">Рабочее место продаж</div>
                </div>
            </div>

            <nav class="space-y-1">
                @foreach ($navItems as $item)
                    @php $active = request()->routeIs($item['route']) || request()->routeIs(Str::before($item['route'], '.').'.*'); @endphp
                    <a href="{{ route($item['route']) }}" class="crm-sidebar-link {{ $active ? 'crm-sidebar-link-active' : '' }}">
                        <x-nav-icon :name="$item['icon']" />
                        <span>{{ $item['label'] }}</span>
                    </a>
                @endforeach
            </nav>

            <div class="mt-auto rounded-lg border border-crm-border bg-white p-3">
                <div class="text-xs font-semibold uppercase text-crm-muted">Демо-роль</div>
                <div class="mt-1 text-sm font-semibold text-crm-text">{{ auth()->user()->name }}</div>
                <div class="mt-1 flex items-center justify-between gap-2">
                    <x-badge :tone="auth()->user()->role->badgeTone()">{{ auth()->user()->role->label() }}</x-badge>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="text-xs font-semibold text-crm-muted hover:text-crm-primary">Выйти</button>
                    </form>
                </div>
            </div>
        </aside>

        <div class="h-screen overflow-hidden lg:pl-56">
            <header class="border-b border-crm-border bg-crm-bg/95 backdrop-blur">
                <div class="flex h-14 items-center justify-between px-4 lg:px-5">
                    <div class="flex items-center gap-3">
                        <button class="crm-btn-secondary px-2.5 lg:hidden" @click="sidebarOpen = true" aria-label="Открыть меню">
                            <x-nav-icon name="menu" />
                        </button>
                        <div>
                            <h1 class="text-base font-bold text-crm-text">{{ $pageTitle ?? 'Панель' }}</h1>
                            @isset($pageSubtitle)
                                <p class="text-xs text-crm-muted">{{ $pageSubtitle }}</p>
                            @endisset
                        </div>
                    </div>
                    <div class="hidden items-center gap-2 md:flex">
                        <div class="rounded-md border border-crm-border bg-white px-3 py-1.5 text-xs text-crm-muted">
                            Демо-песочница
                        </div>
                        {{ $actions ?? '' }}
                    </div>
                </div>
            </header>

            <main class="h-[calc(100vh-3.5rem)] overflow-hidden px-3 py-3 lg:px-5 lg:py-4">
                {{ $slot }}
            </main>
        </div>

        <div
            x-show="toast"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="translate-y-2 opacity-0"
            x-transition:enter-end="translate-y-0 opacity-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="translate-y-0 opacity-100"
            x-transition:leave-end="translate-y-2 opacity-0"
            class="fixed bottom-4 right-4 z-50 rounded-lg border border-crm-border bg-white px-4 py-3 text-sm font-semibold text-crm-text shadow-lg"
            x-text="toast"
        ></div>
    </div>
</body>
</html>
