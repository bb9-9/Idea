<?php

use App\Models\Idea;
use App\Models\User;

it('requires authentication', function()
{
    $idea = Idea::factory()->create();

    $this->get(route('idea.show', $idea))->assertRedirect('login');
});

it('dissalows ideas that are not owned by the user', function()
{
    $user = User::factory()->create();

    $this->actingAs($user);

    $idea = Idea::factory()->create();

    $this->get(route('idea.show', $idea))
        ->assertforbidden();
});
