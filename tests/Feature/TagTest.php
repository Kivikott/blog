<?php

use App\Models\Tag;
use App\Models\User;

beforeEach(function () {
    $this->user = User::factory()->create();
});

test('tag pages are displayed', function () {
    $tag = Tag::factory()->create();

    $this->actingAs($this->user)->get(route('tags.index'))->assertOk()->assertSee($tag->name);
    $this->actingAs($this->user)->get(route('tags.create'))->assertOk();
    $this->actingAs($this->user)->get(route('tags.show', $tag))->assertOk()->assertSee($tag->name);
    $this->actingAs($this->user)->get(route('tags.edit', $tag))->assertOk()->assertSee($tag->name);
});

test('tag can be created', function () {
    $this->actingAs($this->user)->post(route('tags.store'), ['name' => 'laravel'])
        ->assertRedirect(route('tags.index'));
    $this->assertDatabaseHas('tags', ['name' => 'laravel']);
});

test('tag name must be unique', function () {
    Tag::factory()->create(['name' => 'php']);

    $this->actingAs($this->user)->post(route('tags.store'), ['name' => 'php'])
        ->assertSessionHasErrors('name');
});

test('tag can be updated, keeping its own name', function () {
    $tag = Tag::factory()->create(['name' => 'old']);

    $this->actingAs($this->user)->put(route('tags.update', $tag), ['name' => 'old'])
        ->assertSessionHasNoErrors();
    $this->actingAs($this->user)->put(route('tags.update', $tag), ['name' => 'new'])
        ->assertRedirect(route('tags.index'));
    expect($tag->fresh()->name)->toBe('new');
});

test('tag can be deleted', function () {
    $tag = Tag::factory()->create();

    $this->actingAs($this->user)->delete(route('tags.destroy', $tag))->assertRedirect(route('tags.index'));
    $this->assertModelMissing($tag);
});

test('guests cannot manage tags', function () {
    $this->get(route('tags.index'))->assertRedirect(route('login'));
});
