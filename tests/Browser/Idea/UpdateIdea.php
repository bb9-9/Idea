<?php

declare(strict_types=1);

use App\Models\Idea;
use App\Models\User;

test('edits an existing idea', function (): void {
    $this->actingAs($user = User::factory()->create());

    $idea = Idea::factory()->for($user)->create();

    visit(route('idea.show', $idea))
        ->click('@edit-idea-button')
        ->fill('title', 'Some Example Title')
        ->click('@button-status-completed')
        ->fill('description', 'An example description')
        ->fill('@new-link', 'https://laracasts.com')
        ->click('@add-link')
        ->fill('@new-Step', 'Do a thing')
        ->click('@add-step')
        ->fill('@new-Step', 'Do another thing')
        ->click('@add-step')
        ->click('Update')
        ->assertRoute('idea.show', [$idea]);

    expect($idea = $user->ideas()->first())->toMatchArray([
        'title' => 'Some Example Title',
        'status' => 'completed',
        'description' => 'An example description',
        'links' => [$idea->links[0], 'https://laracasts.com'],
    ]);

    expect($idea->steps)->toHaveCount(2);
});
