<?php

use App\Models\Post;
use App\Models\User;

test('logged in user can comment on a post', function () {
    $user = User::factory()->create();
    $post = Post::factory()->for($user)->create();

    $response = $this->actingAs($user)->post(route('comments.store', $post), ['body' => 'Nice post!']);

    $response->assertRedirect(route('post', $post));
    $this->assertDatabaseHas('comments', ['body' => 'Nice post!', 'post_id' => $post->id, 'user_id' => $user->id]);
});

test('comment body is required', function () {
    $user = User::factory()->create();
    $post = Post::factory()->for($user)->create();

    $this->actingAs($user)->post(route('comments.store', $post), ['body' => ''])
        ->assertSessionHasErrors('body');
    $this->assertDatabaseCount('comments', 0);
});

test('guest cannot comment', function () {
    $post = Post::factory()->for(User::factory())->create();

    $this->post(route('comments.store', $post), ['body' => 'Hi'])->assertRedirect(route('login'));
    $this->assertDatabaseCount('comments', 0);
});

test('post page shows comment form only to logged in users', function () {
    $user = User::factory()->create();
    $post = Post::factory()->for($user)->create();

    $this->get(route('post', $post))->assertOk()->assertDontSee('Add comment');
    $this->actingAs($user)->get(route('post', $post))->assertOk()->assertSee('Add comment');
});
