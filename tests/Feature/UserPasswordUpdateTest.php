<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

test('authenticated user can change password with correct current password', function () {
    $user = User::factory()->create([
        'password' => 'old-password',
    ]);

    $response = $this->actingAs($user)->put(route('user.profile.password.update'), [
        'current_password' => 'old-password',
        'new_password' => 'new-password',
        'new_password_confirmation' => 'new-password',
    ]);

    $response->assertRedirect(route('user.profile.password'));
    $response->assertSessionHas('success');

    $user->refresh();

    expect(Hash::check('new-password', $user->password))->toBeTrue();
});

test('password change fails when current password is wrong', function () {
    $user = User::factory()->create([
        'password' => 'old-password',
    ]);

    $response = $this->actingAs($user)->from(route('user.profile.password'))->put(route('user.profile.password.update'), [
        'current_password' => 'wrong-password',
        'new_password' => 'new-password',
        'new_password_confirmation' => 'new-password',
    ]);

    $response->assertRedirect(route('user.profile.password'));
    $response->assertSessionHasErrors('current_password');

    $user->refresh();

    expect(Hash::check('old-password', $user->password))->toBeTrue();
});
