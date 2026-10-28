<?php

use App\Models\Idea;
use App\Models\User;

it('creates a new idea', function () {
    $this->actingAs($user = User::factory()->create());

    visit('/ideas')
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

    expect($user->ideas()->first())->toMatchArray([
        'title' => 'Some Example Title',
        'status' => 'completed',
        'description' => 'Some Example Description',
        'links' => ['https://example.com', 'https://laracasts.com'],
    ]);
});
