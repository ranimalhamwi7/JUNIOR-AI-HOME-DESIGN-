<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class CompareOffersPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_compare_offers_page(): void
    {
        $this->get('/client/proposals/compare')->assertRedirect();
    }

    public function test_non_client_cannot_access_compare_offers_page(): void
    {
        $company = User::factory()->create(['role' => 'company']);

        $this->actingAs($company, 'web')
            ->get('/client/proposals/compare')
            ->assertForbidden();
    }

    public function test_client_can_open_compare_offers_page_with_empty_selection(): void
    {
        $client = User::factory()->create(['role' => 'client']);

        $this->actingAs($client, 'web')
            ->get('/client/proposals/compare')
            ->assertOk()
            ->assertSee('Compare Offers')
            ->assertSee('No Offers Selected');
    }

    public function test_client_cannot_modify_other_clients_offer_from_comparison_flow(): void
    {
        $owner = User::factory()->create(['role' => 'client']);
        $otherClient = User::factory()->create(['role' => 'client']);
        $company = User::factory()->create(['role' => 'company']);

        $projectId = DB::table('projects')->insertGetId([
            'client_id' => $owner->id,
            'title' => 'Owner Project',
            'status' => 'published',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $offerId = DB::table('proposals')->insertGetId([
            'project_id' => $projectId,
            'company_id' => $company->id,
            'title' => 'Offer',
            'description' => 'Scope',
            'offered_price' => 15000,
            'execution_duration' => '3 months',
            'publish_date' => now()->toDateString(),
            'status' => 'pending',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->actingAs($otherClient, 'web')
            ->putJson("/api/client/offers/{$offerId}/respond", ['status' => 'accepted'])
            ->assertForbidden();
    }
}
