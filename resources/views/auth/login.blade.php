<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Вход · CRM Pipeline</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-screen overflow-hidden bg-crm-bg font-sans text-crm-text">
    <main class="grid h-screen overflow-hidden lg:grid-cols-[1.08fr_0.92fr]">
        <section class="flex items-center px-6 py-6 lg:px-14">
            <div class="mx-auto w-full max-w-md">
                <div class="mb-5 flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-crm-primary text-sm font-bold text-white">CP</div>
                    <div>
                        <div class="text-base font-bold">CRM Pipeline</div>
                        <div class="text-sm text-crm-muted">Рабочее место отдела продаж</div>
                    </div>
                </div>

                <div class="crm-panel p-5">
                    <h1 class="text-xl font-bold text-crm-text">Вход в демо CRM</h1>
                    <p class="mt-1 text-sm text-crm-muted">Роли и данные уже подготовлены для демо-сценария.</p>

                    <form method="POST" action="{{ route('login.store') }}" class="mt-5 space-y-3">
                        @csrf
                        <div>
                            <label class="crm-label" for="email">Эл. почта</label>
                            <input id="email" name="email" type="email" autocomplete="email" value="{{ old('email', 'manager@demo.local') }}" class="crm-input" required autofocus>
                            <x-form-error name="email" />
                        </div>
                        <div>
                            <label class="crm-label" for="password">Пароль</label>
                            <input id="password" name="password" type="password" autocomplete="current-password" value="password" class="crm-input" required>
                            <x-form-error name="password" />
                        </div>
                        <label class="flex items-center gap-2 text-sm text-crm-muted">
                            <input type="checkbox" name="remember" class="rounded border-crm-border text-crm-primary focus:ring-crm-primary/20">
                            Запомнить демо-сеанс
                        </label>
                        <button class="crm-btn-primary w-full">Войти</button>
                    </form>
                </div>
            </div>
        </section>

        <section class="hidden border-l border-crm-border bg-white p-6 lg:block">
            <div class="flex h-full flex-col justify-center">
                <div class="mb-5">
                    <div class="text-sm font-semibold uppercase text-crm-muted">Демо-аккаунты</div>
                    <h2 class="mt-2 text-xl font-bold text-crm-text">Реалистичный сценарий отдела продаж</h2>
                    <p class="mt-2 max-w-xl text-sm leading-6 text-crm-muted">
                        Используйте руководителя для полного обзора команды, менеджера для проверки ограничения по владельцу, наблюдателя для режима только чтения.
                    </p>
                </div>

                <div class="grid gap-2.5">
                    @foreach ([
                        ['Администратор', 'admin@demo.local', 'Все записи и настройки доступа'],
                        ['Руководитель', 'manager@demo.local', 'Командная панель и воронка'],
                        ['Менеджер', 'rep@demo.local', 'Только свои лиды и сделки'],
                        ['Наблюдатель', 'viewer@demo.local', 'Просмотр без изменений'],
                    ] as [$role, $email, $hint])
                        <div class="rounded-lg border border-crm-border bg-crm-bg p-3">
                            <div class="flex items-center justify-between gap-3">
                                <div class="font-semibold text-crm-text">{{ $role }}</div>
                                <code class="rounded bg-white px-2 py-1 text-xs text-crm-muted">пароль: password</code>
                            </div>
                            <div class="mt-1 text-sm text-crm-primary">{{ $email }}</div>
                            <div class="mt-1 text-xs text-crm-muted">{{ $hint }}</div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    </main>
</body>
</html>
