<?php

use App\Livewire\Admin\Users\Show;
use App\Models\User;
use Livewire\Livewire;

use function Pest\Laravel\actingAs;

it('should be able to show all details of the user in the component', function () {
    $admin = User::factory()->admin()->create();
    $user  = User::factory()->deleted()->create();

    actingAs($admin);

    Livewire::test(Show::class)
        ->call('loadUser', $user->id)
        ->assertSet('user.id', $user->id)
        ->assertSet('modal', true)
        ->assertSee($user->name)
        ->assertSee($user->email)
        ->assertSee($user->created_at->format('d/m/Y H:i:s'))
        ->assertSee($user->updated_at->format('d/m/Y H:i:s'))
        ->assertSee($user->deleted_at->format('d/m/Y H:i:s'))
        ->assertSee($user->deleted_by->name ?? 'N/A');
});

it('should open the user details modal', function () {
    $admin = User::factory()->admin()->create();
    $user  = User::factory()->deleted()->create();

    actingAs($admin);

    Livewire::test(Show::class)
        ->call('loadUser', $user->id)
        ->assertSet('modal', true);
});
