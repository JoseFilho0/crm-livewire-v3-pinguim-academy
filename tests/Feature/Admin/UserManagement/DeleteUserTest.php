<?php

use App\Livewire\Admin\Users\Delete;
use App\Models\User;
use App\Notifications\UserDeletedNotification;
use Illuminate\Support\Facades\Notification;
use Livewire\Livewire;

use function Pest\Laravel\{assertNotSoftDeleted, assertSoftDeleted};

it('should be able to delete a user', function () {
    $user        = User::factory()->admin()->create();
    $forDeletion = User::factory()->create();

    Livewire::actingAs($user)->test(Delete::class, ['user' => $forDeletion])
        ->set('modal', true)
        ->set('confirmation_confirmation', 'DART VADER')
        ->call('destroy')
        ->assertSet('modal', false)
        ->assertDispatched('user::deleted');

    assertSoftDeleted('users', [
        'id'         => $forDeletion->id,
        'deleted_by' => $user->id,
    ]);

    expect($forDeletion->refresh()->deletedBy->is($user))->toBeTrue();
});

it('should have a confirmation before deletion', function () {
    $user        = User::factory()->admin()->create();
    $forDeletion = User::factory()->create();

    Livewire::actingAs($user)->test(Delete::class, ['user' => $forDeletion])
        ->call('destroy')
        ->assertHasErrors(['confirmation' => 'confirmed'])
        ->assertNotDispatched('user::deleted');

    assertNotSoftDeleted('users', [
        'id' => $forDeletion->id,
    ]);

    expect($forDeletion->refresh()->deleted_by)->toBeNull();
});

it('should send a notification to the user telling him that his has no long access to the application', function () {
    Notification::fake();

    $user        = User::factory()->admin()->create();
    $forDeletion = User::factory()->create();

    Livewire::actingAs($user)->test(Delete::class, ['user' => $forDeletion])
        ->set('confirmation_confirmation', 'DART VADER')
        ->call('destroy');

    Notification::assertSentTo($forDeletion, UserDeletedNotification::class);
});

it('prevents the logged-in user from deleting their own account', function () {
    Notification::fake();
    $user = User::factory()->admin()->create();

    Livewire::actingAs($user)
        ->test(Delete::class, ['user' => $user])
        ->set('confirmation_confirmation', 'DART VADER')
        ->call('destroy')
        ->assertForbidden()
        ->assertNotDispatched('user::deleted');

    assertNotSoftDeleted('users', ['id' => $user->id]);
    Notification::assertNothingSent();
});
