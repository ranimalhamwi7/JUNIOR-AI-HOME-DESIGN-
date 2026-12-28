<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ClientOffersPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_blocked_from_client_offers_page(): void
    {
        $this->get('/client/proposals')->assertRedirect();
    }

    public function test_non_client_is_blocked_from_client_offers_page(): void
    {
        $user = User::factory()->create(['role' => 'company']);

        $this->actingAs($user, 'web')
            ->get('/client/proposals')
            ->assertForbidden();
    }

    public function test_client_can_view_offers_page_with_empty_database(): void
    {
        $client = User::factory()->create(['role' => 'client']);

        $this->actingAs($client, 'web')
            ->get('/client/proposals')
            ->assertOk()
            ->assertSee('No Offers Yet')
            ->assertSee('CLIENT SPACE / OFFERS');
    }

    public function test_accepting_offer_rejects_other_pending_offers_and_blocks_reprocessing(): void
    {
        $client = User::factory()->create(['role' => 'client']);
        $companyA = User::factory()->create(['role' => 'company', 'name' => 'Company A']);
        $companyB = User::factory()->create(['role' => 'company', 'name' => 'Company B']);

        $projectId = DB::table('projects')->insertGetId([
            'client_id' => $client->id,
            'title' => 'Villa Project',
            'status' => 'published',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $offerA = DB::table('proposals')->insertGetId([
            'project_id' => $projectId,
            'company_id' => $companyA->id,
            'title' => 'Offer A',
            'description' => 'Scope A',
            'offered_price' => 10000,
            'execution_duration' => '3 months',
            'publish_date' => now()->toDateString(),
            'status' => 'pending',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $offerB = DB::table('proposals')->insertGetId([
            'project_id' => $projectId,
            'company_id' => $companyB->id,
            'title' => 'Offer B',
            'description' => 'Scope B',
            'offered_price' => 12000,
            'execution_duration' => '4 months',
            'publish_date' => now()->toDateString(),
            'status' => 'pending',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->actingAs($client, 'web')
            ->putJson("/api/client/offers/{$offerA}/respond", ['status' => 'accepted'])
            ->assertOk();

        $this->assertDatabaseHas('proposals', ['proposal_id' => $offerA, 'status' => 'accepted']);
        $this->assertDatabaseHas('proposals', ['proposal_id' => $offerB, 'status' => 'rejected']);

        $this->actingAs($client, 'web')
            ->putJson("/api/client/offers/{$offerA}/respond", ['status' => 'rejected'])
            ->assertStatus(409);
    }

    public function test_client_cannot_modify_offer_from_another_clients_project(): void
    {
        $owner = User::factory()->create(['role' => 'client']);
        $otherClient = User::factory()->create(['role' => 'client']);
        $company = User::factory()->create(['role' => 'company']);

        $projectId = DB::table('projects')->insertGetId([
            'client_id' => $owner->id,
            'title' => 'Private Project',
            'status' => 'published',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $offerId = DB::table('proposals')->insertGetId([
            'project_id' => $projectId,
            'company_id' => $company->id,
            'title' => 'Private Offer',
            'description' => 'Scope',
            'offered_price' => 9000,
            'execution_duration' => '2 months',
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
