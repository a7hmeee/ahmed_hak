<?php

use App\Enums\EventStatus;
use App\Enums\Role;
use App\Livewire\EventsManager;
use App\Models\Event;
use App\Models\User;
use Livewire\Livewire;

beforeEach(function () {
    $this->user = User::factory()->create(['role' => Role::Provider]);
    $this->actingAs($this->user);
});

it('renders the events page', function () {
    Livewire::test(EventsManager::class)
        ->assertStatus(200)
        ->assertViewIs('livewire.events-manager');
});

it('creates an event', function () {
    Livewire::test(EventsManager::class)
        ->call('create')
        ->assertSet('showFormModal', true)
        ->set('form.title', 'Community Meetup')
        ->set('form.description', 'Monthly gathering')
        ->set('form.event_date', now()->addDays(30)->format('Y-m-d\TH:i'))
        ->set('form.location_lat', '24.7136')
        ->set('form.location_lng', '46.6753')
        ->call('save')
        ->assertSet('showFormModal', false);

    $this->assertDatabaseHas('events', [
        'title' => 'Community Meetup',
        'user_id' => $this->user->id,
        'status' => EventStatus::Scheduled,
    ]);
});

it('edits an event', function () {
    $event = Event::factory()->create(['user_id' => $this->user->id]);

    Livewire::test(EventsManager::class)
        ->call('edit', $event->id)
        ->assertSet('showFormModal', true)
        ->set('form.title', 'Updated Event')
        ->call('save');

    $this->assertDatabaseHas('events', [
        'id' => $event->id,
        'title' => 'Updated Event',
    ]);
});

it('cancels an event', function () {
    $event = Event::factory()->create([
        'user_id' => $this->user->id,
        'status' => EventStatus::Scheduled,
    ]);

    Livewire::test(EventsManager::class)
        ->call('cancelEvent', $event->id);

    $this->assertDatabaseHas('events', [
        'id' => $event->id,
        'status' => EventStatus::Cancelled,
    ]);
});

it('deletes an event', function () {
    $event = Event::factory()->create(['user_id' => $this->user->id]);

    Livewire::test(EventsManager::class)
        ->call('confirmDelete', $event->id)
        ->call('delete');

    $this->assertDatabaseMissing('events', ['id' => $event->id]);
});

it('validates event creation', function () {
    Livewire::test(EventsManager::class)
        ->call('create')
        ->set('form.title', '')
        ->call('save')
        ->assertHasErrors(['form.title']);
});
