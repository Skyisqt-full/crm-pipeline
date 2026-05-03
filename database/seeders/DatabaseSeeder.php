<?php

namespace Database\Seeders;

use App\Enums\DealStage;
use App\Enums\DealStatus;
use App\Enums\LeadStatus;
use App\Enums\UserRole;
use App\Models\ActivityLog;
use App\Models\Deal;
use App\Models\Lead;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $users = collect([
            ['name' => 'Анна Админ', 'email' => 'admin@demo.local', 'role' => UserRole::Admin],
            ['name' => 'Максим Руководитель', 'email' => 'manager@demo.local', 'role' => UserRole::SalesManager],
            ['name' => 'София Менеджер', 'email' => 'rep@demo.local', 'role' => UserRole::SalesRep],
            ['name' => 'Виктор Наблюдатель', 'email' => 'viewer@demo.local', 'role' => UserRole::Viewer],
            ['name' => 'Иван Менеджер', 'email' => 'ivan.rep@demo.local', 'role' => UserRole::SalesRep],
            ['name' => 'Надежда Менеджер', 'email' => 'nadia.rep@demo.local', 'role' => UserRole::SalesRep],
        ])->mapWithKeys(fn (array $user) => [
            $user['email'] => User::create([
                'name' => $user['name'],
                'email' => $user['email'],
                'password' => 'password',
                'role' => $user['role'],
                'active' => true,
                'email_verified_at' => now(),
            ]),
        ]);

        $owners = $users->except('viewer@demo.local')->values();
        $leadSources = ['Сайт', 'Рекомендация', 'Соцсеть', 'Партнер', 'Исходящий контакт', 'Конференция'];
        $contactNames = [
            'Ольга Петрова',
            'Дмитрий Иванов',
            'Елена Соколова',
            'Алексей Морозов',
            'Марина Волкова',
            'Никита Орлов',
            'Татьяна Белова',
            'Роман Кузнецов',
            'Ирина Смирнова',
            'Павел Новиков',
        ];
        $companies = [
            'Северная розница',
            'Атлас логистика',
            'Финансовое ядро',
            'Яркие кадры',
            'Вектор облака',
            'Кобальт производство',
            'Медлайн аналитика',
            'Астерия продукты',
            'Омни торговля',
            'Бухгалтерская линия',
            'Синяя энергия',
            'Городской автопарк',
            'Праймдеск',
            'Новум право',
            'Гавань данных',
            'Зеленые поставки',
            'Виста туризм',
            'Пульс рынка',
            'Основное строительство',
            'Восточный телеком',
            'Квантовая реклама',
            'Серебряное страхование',
            'Меркурий образование',
            'Точка груза',
            'Студия лидогенерации',
            'Северные финансы',
        ];

        foreach ($companies as $index => $company) {
            $status = match (true) {
                $index % 9 === 0 => LeadStatus::Lost,
                $index % 7 === 0 => LeadStatus::Converted,
                $index % 5 === 0 => LeadStatus::Qualified,
                $index % 3 === 0 => LeadStatus::Contacted,
                default => LeadStatus::New,
            };

            $createdAt = now()->subDays(28 - $index);
            $updatedAt = $createdAt->copy()->addDays(fake()->numberBetween(1, 8));
            if ($updatedAt->isFuture()) {
                $updatedAt = now()->subHours(fake()->numberBetween(1, 48));
            }

            $lead = Lead::create([
                'name' => $contactNames[$index % count($contactNames)],
                'company' => $company,
                'phone' => fake()->phoneNumber(),
                'email' => 'contact'.($index + 1).'@demo.local',
                'source' => $leadSources[$index % count($leadSources)],
                'status' => $status,
                'owner_id' => $owners[$index % $owners->count()]->id,
                'estimated_budget' => fake()->numberBetween(8, 95) * 1000,
                'notes' => fake()->randomElement([
                    'Интерес к автоматизации follow-up и отчетности по отделу продаж.',
                    'Нужен пилот для команды из 8-12 менеджеров, бюджет подтверждается.',
                    'Просили показать панель воронки и права наблюдателя для руководства.',
                    'Есть интеграция с биллингом, внешний API пока обсуждается.',
                ]),
                'created_at' => $createdAt,
                'updated_at' => $updatedAt,
            ]);

            $lead->comments()->create([
                'user_id' => $lead->owner_id,
                'body' => fake()->randomElement([
                    'Первичный контакт состоялся, следующий шаг - звонок для квалификации.',
                    'Клиент запросил короткий демо-сценарий и пример отчета по сделкам.',
                    'Нужно уточнить бюджет и сроки принятия решения.',
                ]),
                'created_at' => $lead->created_at->copy()->addHours(5),
                'updated_at' => $lead->created_at->copy()->addHours(5),
            ]);

            ActivityLog::create([
                'user_id' => $lead->owner_id,
                'entity_type' => Lead::class,
                'entity_id' => $lead->id,
                'action' => 'lead.created',
                'payload' => ['status' => $status->value, 'source' => $lead->source],
                'created_at' => $lead->created_at,
                'updated_at' => $lead->created_at,
            ]);
        }

        $leadPool = Lead::query()->whereIn('status', [LeadStatus::Qualified->value, LeadStatus::Converted->value])->get();
        $dealStages = [
            DealStage::Incoming,
            DealStage::Incoming,
            DealStage::Qualification,
            DealStage::Qualification,
            DealStage::Proposal,
            DealStage::Proposal,
            DealStage::Proposal,
            DealStage::Negotiation,
            DealStage::Negotiation,
            DealStage::Negotiation,
            DealStage::Won,
            DealStage::Won,
            DealStage::Lost,
            DealStage::Incoming,
            DealStage::Qualification,
            DealStage::Proposal,
            DealStage::Negotiation,
            DealStage::Won,
            DealStage::Lost,
            DealStage::Proposal,
        ];

        foreach ($dealStages as $index => $stage) {
            $lead = $leadPool[$index % max($leadPool->count(), 1)] ?? Lead::query()->firstOrFail();
            $status = match ($stage) {
                DealStage::Won => DealStatus::Won,
                DealStage::Lost => DealStatus::Lost,
                default => DealStatus::Open,
            };
            $createdAt = now()->subDays(22 - min($index, 19));
            $updatedAt = $createdAt->copy()->addDays(fake()->numberBetween(1, 10));
            if ($updatedAt->isFuture()) {
                $updatedAt = now()->subHours(fake()->numberBetween(1, 48));
            }

            $deal = Deal::create([
                'title' => fake()->randomElement([
                    'Годовое внедрение CRM',
                    'Автоматизация воронки',
                    'Пакет аналитики продаж',
                    'Пилот панели руководителя',
                ]).' #'.($index + 1),
                'company' => $lead->company,
                'contact_name' => $lead->name,
                'amount' => fake()->numberBetween(12, 180) * 1000,
                'currency' => 'USD',
                'stage' => $stage,
                'probability' => $stage->defaultProbability(),
                'expected_close_date' => now()->addDays(fake()->numberBetween(-10, 45))->toDateString(),
                'owner_id' => $lead->owner_id,
                'lead_id' => $lead->id,
                'status' => $status,
                'created_at' => $createdAt,
                'updated_at' => $updatedAt,
            ]);

            $deal->comments()->create([
                'user_id' => $deal->owner_id,
                'body' => fake()->randomElement([
                    'Следующий шаг: согласовать коммерческое предложение и список участников.',
                    'Есть риск по срокам закупки, нужен повторный контакт через два дня.',
                    'Клиент просит показать журнал действий и роли на демо.',
                    'Обсуждается скидка при годовом контракте.',
                ]),
                'created_at' => $deal->created_at->copy()->addDay(),
                'updated_at' => $deal->created_at->copy()->addDay(),
            ]);

            ActivityLog::create([
                'user_id' => $deal->owner_id,
                'entity_type' => Deal::class,
                'entity_id' => $deal->id,
                'action' => 'deal.created',
                'payload' => ['stage' => $stage->value, 'amount' => $deal->amount],
                'created_at' => $deal->created_at,
                'updated_at' => $deal->created_at,
            ]);

            if ($index % 3 === 0) {
                ActivityLog::create([
                    'user_id' => $users['manager@demo.local']->id,
                    'entity_type' => Deal::class,
                    'entity_id' => $deal->id,
                    'action' => 'deal.stage_changed',
                    'payload' => ['from' => DealStage::Incoming->value, 'to' => $stage->value],
                    'created_at' => $deal->updated_at,
                    'updated_at' => $deal->updated_at,
                ]);
            }
        }
    }
}
