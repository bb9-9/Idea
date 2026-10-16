<?php

use App\Models\User;

test('It logs in a user', function (): void {
    $user = User::factory()->create(
        ['email' => 'john@example.com', 'password' => bcrypt('password')]
    );
    visit('/login')
        ->fill('email', 'john@example.com')
        ->fill('password', 'password')
        ->click('Sign in!')
        ->assertPathIs('/');

    $this->assertAuthenticated();
});

it('It logs out a user', function (): void {
    $user = User::factory()->create();


    $this->actingAs($user);


    visit('/')
        ->click('Logout')
        ->assertPathIs('/');

    $this->assertGuest();
});
