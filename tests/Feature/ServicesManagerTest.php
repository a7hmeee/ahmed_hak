<?php

use App\Enums\Category;
use App\Enums\Role;
use App\Enums\ServiceStatus;
use App\Enums\VerificationStatus;
use App\Livewire\ServicesManager;
use App\Models\Service;
use App\Models\User;
use Livewire\Livewire;

beforeEach(function () {
    $this->user = User::factory()->create(['role' => Role::Provider]);
    $this->actingAs($this->user);
});

it('renders the services page', function () {
    Livewire::test(ServicesManager::class)
        ->assertStatus(200)
        ->assertViewIs('livewire.services-manager');
});

it('creates a service', function () {
    Livewire::test(ServicesManager::class)
        ->call('create')
        ->assertSet('showFormModal', true)
        ->set('form.title', 'Test Service')
        ->set('form.description', 'Test Description')
        ->set('form.category', Category::Medical->value)
        ->set('form.location_lat', '24.7136')
        ->set('form.location_lng', '46.6753')
        ->set('form.contact_phone', '123456789')
        ->set('form.availability_status', ServiceStatus::Active->value)
        ->set('form.verification_status', VerificationStatus::Pending->value)
        ->call('save')
        ->assertSet('showFormModal', false);

    $this->assertDatabaseHas('services', [
        'title' => 'Test Service',
        'user_id' => $this->user->id,
    ]);
});

it('edits a service', function () {
    $service = Service::factory()->create(['user_id' => $this->user->id]);

    Livewire::test(ServicesManager::class)
        ->call('edit', $service->id)
        ->assertSet('showFormModal', true)
        ->assertSet('form.title', $service->title)
        ->set('form.title', 'Updated Service')
        ->call('save')
        ->assertSet('showFormModal', false);

    $this->assertDatabaseHas('services', [
        'id' => $service->id,
        'title' => 'Updated Service',
    ]);
});

it('deletes a service', function () {
    $service = Service::factory()->create(['user_id' => $this->user->id]);

    Livewire::test(ServicesManager::class)
        ->call('confirmDelete', $service->id)
        ->assertSet('confirmingDeleteId', $service->id)
        ->call('delete');

    $this->assertDatabaseMissing('services', ['id' => $service->id]);
});

it('validates service creation', function () {
    Livewire::test(ServicesManager::class)
        ->call('create')
        ->set('form.title', '')
        ->call('save')
        ->assertHasErrors(['form.title']);
});

it('rates a service', function () {
    $service = Service::factory()->create();

    Livewire::test(ServicesManager::class)
        ->call('openRating', $service->id)
        ->assertSet('ratingValue', 5);
});
