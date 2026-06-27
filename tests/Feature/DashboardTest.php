<?php

use App\Enums\Role;
use App\Livewire\DashboardOverview;
use App\Models\User;
use Livewire\Livewire;

beforeEach(function () {
    $this->user = User::factory()->create(['role' => Role::Resident]);
    $this->actingAs($this->user);
});

it('renders the dashboard page', function () {
    Livewire::test(DashboardOverview::class)
        ->assertStatus(200)
        ->assertViewIs('livewire.dashboard-overview');
});

it('displays the public landing page', function () {
    $response = $this->get('/');
    $response->assertOk();
});

it('requires authentication for dashboard', function () {
    auth()->logout();
    $this->get('/dashboard')->assertRedirect('/login');
});
