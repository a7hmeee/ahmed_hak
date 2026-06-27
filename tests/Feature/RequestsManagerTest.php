<?php

use App\Enums\Category;
use App\Enums\RequestStatus;
use App\Enums\Role;
use App\Enums\UrgencyLevel;
use App\Livewire\RequestsManager;
use App\Models\Request;
use App\Models\User;
use Livewire\Livewire;

beforeEach(function () {
    $this->user = User::factory()->create(['role' => Role::Resident]);
    $this->actingAs($this->user);
});

it('renders the requests page', function () {
    Livewire::test(RequestsManager::class)
        ->assertStatus(200)
        ->assertViewIs('livewire.requests-manager');
});

it('creates a request', function () {
    Livewire::test(RequestsManager::class)
        ->call('create')
        ->assertSet('showFormModal', true)
        ->set('form.title', 'Help Needed')
        ->set('form.description', 'I need help')
        ->set('form.category', Category::Emergency->value)
        ->set('form.urgency_level', UrgencyLevel::High->value)
        ->set('form.location_lat', '24.7136')
        ->set('form.location_lng', '46.6753')
        ->call('save')
        ->assertSet('showFormModal', false);

    $this->assertDatabaseHas('requests', [
        'title' => 'Help Needed',
        'user_id' => $this->user->id,
        'status' => RequestStatus::Open,
    ]);
});

it('edits a request', function () {
    $request = Request::factory()->create(['user_id' => $this->user->id]);

    Livewire::test(RequestsManager::class)
        ->call('edit', $request->id)
        ->assertSet('showFormModal', true)
        ->set('form.title', 'Updated Request')
        ->call('save');

    $this->assertDatabaseHas('requests', [
        'id' => $request->id,
        'title' => 'Updated Request',
    ]);
});

it('marks request in progress', function () {
    $request = Request::factory()->create([
        'user_id' => $this->user->id,
        'status' => RequestStatus::Open,
    ]);

    Livewire::test(RequestsManager::class)
        ->call('markInProgress', $request->id);

    $this->assertDatabaseHas('requests', [
        'id' => $request->id,
        'status' => RequestStatus::InProgress,
    ]);
});

it('marks request resolved', function () {
    $request = Request::factory()->create([
        'user_id' => $this->user->id,
        'status' => RequestStatus::InProgress,
    ]);

    Livewire::test(RequestsManager::class)
        ->call('markResolved', $request->id);

    $this->assertDatabaseHas('requests', [
        'id' => $request->id,
        'status' => RequestStatus::Resolved,
    ]);
});

it('deletes a request', function () {
    $request = Request::factory()->create(['user_id' => $this->user->id]);

    Livewire::test(RequestsManager::class)
        ->call('confirmDelete', $request->id)
        ->call('delete');

    $this->assertDatabaseMissing('requests', ['id' => $request->id]);
});

it('validates request creation', function () {
    Livewire::test(RequestsManager::class)
        ->call('create')
        ->set('form.title', '')
        ->call('save')
        ->assertHasErrors(['form.title']);
});
