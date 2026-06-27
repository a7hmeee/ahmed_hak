<?php

use App\Enums\Role;
use App\Livewire\AdminUsers;
use App\Models\User;
use Livewire\Livewire;

beforeEach(function () {
    $this->admin = User::factory()->create(['role' => Role::Admin]);
    $this->actingAs($this->admin);
});

it('renders the admin users page', function () {
    Livewire::test(AdminUsers::class)
        ->assertStatus(200)
        ->assertViewIs('livewire.admin-users');
});

it('lists users', function () {
    User::factory()->count(3)->create();

    Livewire::test(AdminUsers::class)
        ->assertViewHas('users');
});

it('toggles user active status', function () {
    $user = User::factory()->create(['is_active' => true]);

    Livewire::test(AdminUsers::class)
        ->call('toggleActive', $user->id);

    $this->assertFalse($user->fresh()->is_active);
});

it('prevents admin from toggling own status', function () {
    Livewire::test(AdminUsers::class)
        ->call('toggleActive', $this->admin->id);

    $this->assertTrue($this->admin->fresh()->is_active);
});

it('changes user role', function () {
    $user = User::factory()->create(['role' => Role::Resident]);

    Livewire::test(AdminUsers::class)
        ->call('changeRole', $user->id, Role::Provider->value);

    expect($user->fresh()->role)->toBe(Role::Provider);
});

it('rejects invalid role', function () {
    $user = User::factory()->create(['role' => Role::Resident]);

    Livewire::test(AdminUsers::class)
        ->call('changeRole', $user->id, 'superadmin')
        ->assertHasErrors(['role']);
});

it('deletes a user', function () {
    $user = User::factory()->create();

    Livewire::test(AdminUsers::class)
        ->call('confirmDelete', $user->id)
        ->call('delete');

    $this->assertDatabaseMissing('users', ['id' => $user->id]);
});

it('searches users', function () {
    User::factory()->create(['name' => 'Ahmed Khan']);
    User::factory()->create(['name' => 'Sara Ali']);

    Livewire::test(AdminUsers::class)
        ->set('search', 'Ahmed')
        ->assertViewHas('users', function ($users) {
            return $users->count() === 1 && $users->first()->name === 'Ahmed Khan';
        });
});
