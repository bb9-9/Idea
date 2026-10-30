<?php

use App\Models\User;

it('creates a new idea', function (): void {
    $this->actingAs($user = User::factory()->create());

    $page = visit('/ideas')
        ->click('@create-idea-button')
        ->fill('title', 'Some Example Title')
        ->click('@button-status-completed')
        ->fill('description', 'Some Example Description')
        ->fill('@new-link', 'https://example.com')
        ->click('@add-link')
        ->fill('@new-link', 'https://laracasts.com')
        ->click('@add-link')
        ->click('Create')
        ->assertPathIs('/ideas');

    $page
        ->assertDontSee('The title field is required')
        ->assertDontSee('The status field is required')
        ->assertDontSee('The links.0 field must be a valid URL')
        ->assertDontSee('The links.1 field must be a valid URL');

    expect($user->ideas()->count())->toBe(1);
});
