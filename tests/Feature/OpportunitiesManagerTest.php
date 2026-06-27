<?php

use App\Enums\OpportunityStatus;
use App\Enums\OpportunityType;
use App\Enums\Role;
use App\Livewire\OpportunitiesManager;
use App\Models\Opportunity;
use App\Models\User;
use Livewire\Livewire;

beforeEach(function () {
    $this->user = User::factory()->create(['role' => Role::Provider]);
    $this->actingAs($this->user);
});

it('renders the opportunities page', function () {
    Livewire::test(OpportunitiesManager::class)
        ->assertStatus(200)
        ->assertViewIs('livewire.opportunities-manager');
});

it('creates an opportunity', function () {
    Livewire::test(OpportunitiesManager::class)
        ->call('create')
        ->assertSet('showFormModal', true)
        ->set('form.title', 'Job Opening')
        ->set('form.description', 'We are hiring')
        ->set('form.type', OpportunityType::Job->value)
        ->call('save')
        ->assertSet('showFormModal', false);

    $this->assertDatabaseHas('opportunities', [
        'title' => 'Job Opening',
        'user_id' => $this->user->id,
        'status' => OpportunityStatus::Active,
    ]);
});

it('edits an opportunity', function () {
    $opp = Opportunity::factory()->create(['user_id' => $this->user->id]);

    Livewire::test(OpportunitiesManager::class)
        ->call('edit', $opp->id)
        ->assertSet('showFormModal', true)
        ->set('form.title', 'Updated Opportunity')
        ->call('save');

    $this->assertDatabaseHas('opportunities', [
        'id' => $opp->id,
        'title' => 'Updated Opportunity',
    ]);
});

it('closes an opportunity', function () {
    $opp = Opportunity::factory()->create([
        'user_id' => $this->user->id,
        'status' => OpportunityStatus::Active,
    ]);

    Livewire::test(OpportunitiesManager::class)
        ->call('closeOpportunity', $opp->id);

    $this->assertDatabaseHas('opportunities', [
        'id' => $opp->id,
        'status' => OpportunityStatus::Closed,
    ]);
});

it('deletes an opportunity', function () {
    $opp = Opportunity::factory()->create(['user_id' => $this->user->id]);

    Livewire::test(OpportunitiesManager::class)
        ->call('confirmDelete', $opp->id)
        ->call('delete');

    $this->assertDatabaseMissing('opportunities', ['id' => $opp->id]);
});

it('validates opportunity creation', function () {
    Livewire::test(OpportunitiesManager::class)
        ->call('create')
        ->set('form.title', '')
        ->call('save')
        ->assertHasErrors(['form.title']);
});
