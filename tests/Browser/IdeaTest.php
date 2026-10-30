<?php

declare(strict_types=1);

use App\Models\Idea;
use App\Models\User;

it('creates a new idea', function (): void {
    $this->actingAs($user = User::factory()->create());

    visit('/ideas')
        ->click('@create-idea-button')
        ->fill('title', 'Some Example Title')
        ->click('@button-status-completed')
        ->fill('description', 'An example description')
        ->fill('@new-link', 'https://laracasts.com')
        ->click('@add-link')
        ->fill('@new-link', 'https://laravel.com')
        ->click('@add-link')
        ->fill('@new-Step' , 'blah blah')
        ->click('@add-step')
        ->fill('@new-Step' , 'blah blah again')
        ->click('@add-step')
        ->click('Create')
        ->assertPathIs('/ideas');

    expect($idea = $user->ideas()->first())->toMatchArray([
        'title' => 'Some Example Title',
        'status' => 'completed',
        'description' => 'An example description',
        'links' => ['https://laracasts.com', 'https://laravel.com'],
    ]);

    expect($idea->steps)->toHaveCount(2);
});


test('edits a new idea', function (): void {
    $this->actingAs($user = User::factory()->create());

    $idea = Idea::factory()->for($user)->create();

    visit(route('idea.show', $idea))
        ->click('@edit-idea-button')
        ->fill('title', 'Some Example Title')
        ->click('@button-status-completed')
        ->fill('description', 'An example description')
        ->fill('@new-link', 'https://laracasts.com')
        ->click('@add-link')
        ->fill('@new-link', 'https://laravel.com')
        ->click('@add-link')
        ->fill('@new-Step' , 'blah blah')
        ->click('@add-step')
        ->fill('@new-Step' , 'blah blah again')
        ->click('@add-step')
        ->click('Create')
        ->assertPathIs('/ideas');

    expect($idea = $user->ideas()->first())->toMatchArray([
        'title' => 'Some Example Title',
        'status' => 'completed',
        'description' => 'An example description',
        'links' => ['https://laracasts.com', 'https://laravel.com'],
    ]);

    expect($idea->steps)->toHaveCount(2);
});
