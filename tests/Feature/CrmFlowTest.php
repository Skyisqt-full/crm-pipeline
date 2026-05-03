<?php

namespace Tests\Feature;

use App\Enums\DealStage;
use App\Enums\DealStatus;
use App\Enums\LeadStatus;
use App\Enums\UserRole;
use App\Models\ActivityLog;
use App\Models\Deal;
use App\Models\Lead;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CrmFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
    }

    public function test_viewer_cannot_create_lead(): void
    {
        $viewer = User::factory()->create([
            'role' => UserRole::Viewer,
            'active' => true,
        ]);

        $this->actingAs($viewer)
            ->post(route('leads.store'), $this->leadPayload($viewer))
            ->assertForbidden();
    }

    public function test_sales_rep_can_only_view_owned_leads(): void
    {
        $owner = User::factory()->create(['role' => UserRole::SalesRep, 'active' => true]);
        $other = User::factory()->create(['role' => UserRole::SalesRep, 'active' => true]);
        $lead = Lead::create($this->leadPayload($owner));

        $this->actingAs($other)->get(route('leads.show', $lead))->assertForbidden();
        $this->actingAs($owner)->get(route('leads.show', $lead))->assertOk();
    }

    public function test_lead_conversion_creates_deal_and_activity_log(): void
    {
        $rep = User::factory()->create(['role' => UserRole::SalesRep, 'active' => true]);
        $lead = Lead::create($this->leadPayload($rep, ['status' => LeadStatus::Qualified->value]));

        $this->actingAs($rep)
            ->post(route('leads.convert', $lead), [
                'title' => 'Pilot rollout',
                'amount' => 42000,
                'currency' => 'USD',
                'expected_close_date' => now()->addMonth()->toDateString(),
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('leads', [
            'id' => $lead->id,
            'status' => LeadStatus::Converted->value,
        ]);
        $this->assertDatabaseHas('deals', [
            'lead_id' => $lead->id,
            'title' => 'Pilot rollout',
            'stage' => DealStage::Incoming->value,
        ]);
        $this->assertDatabaseHas('activity_logs', [
            'entity_type' => Lead::class,
            'entity_id' => $lead->id,
            'action' => 'lead.converted',
        ]);
    }

    public function test_pipeline_stage_update_sets_status_and_logs_event(): void
    {
        $manager = User::factory()->create(['role' => UserRole::SalesManager, 'active' => true]);
        $deal = Deal::create($this->dealPayload($manager));

        $this->actingAs($manager)
            ->patch(route('deals.stage.update', $deal), ['stage' => DealStage::Won->value])
            ->assertRedirect();

        $this->assertDatabaseHas('deals', [
            'id' => $deal->id,
            'stage' => DealStage::Won->value,
            'status' => DealStatus::Won->value,
            'probability' => 100,
        ]);
        $this->assertSame(1, ActivityLog::where('action', 'deal.stage_changed')->count());
    }

    /**
     * @param array<string, mixed> $overrides
     * @return array<string, mixed>
     */
    private function leadPayload(User $owner, array $overrides = []): array
    {
        return [
            'name' => 'Olga Petrova',
            'company' => 'Demo Company',
            'phone' => '+1 555 0100',
            'email' => 'olga@example.test',
            'source' => 'Website',
            'status' => LeadStatus::New->value,
            'owner_id' => $owner->id,
            'estimated_budget' => 25000,
            'notes' => 'Interested in pipeline dashboard.',
            ...$overrides,
        ];
    }

    /**
     * @param array<string, mixed> $overrides
     * @return array<string, mixed>
     */
    private function dealPayload(User $owner, array $overrides = []): array
    {
        return [
            'title' => 'CRM pilot',
            'company' => 'Demo Company',
            'contact_name' => 'Olga Petrova',
            'amount' => 38000,
            'currency' => 'USD',
            'stage' => DealStage::Proposal->value,
            'probability' => 50,
            'expected_close_date' => now()->addDays(14)->toDateString(),
            'owner_id' => $owner->id,
            'status' => DealStatus::Open->value,
            ...$overrides,
        ];
    }
}
