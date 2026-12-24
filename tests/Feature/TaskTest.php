<?php

use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('creates a task', function () {
    $this->postJson('/api/tasks', ['title' => 'Learn Git'])->assertCreated();

    $this->assertDatabaseHas('tasks', ['title' => 'Learn Git']);
});

it('rejects a task without a title', function () {
    $this->postJson('/api/tasks', [])->assertJsonValidationErrors('title');
});

it('marks a task as done', function () {
    $task = Task::create(['title' => 'Learn CI']);

    $this->patchJson("/api/tasks/{$task->id}/done")->assertOk();

    expect((bool) $task->fresh()->is_done)->toBeTrue();
});

it('returns 404 when marking a missing task as done', function () {
    $this->patchJson('/api/tasks/999/done')->assertNotFound();
});

it('returns the completion percentage', function () {
    Task::factory()->completed()->create();
    Task::factory()->pending()->create();
    Task::factory()->pending()->create();

    $this->getJson('/api/progress')
        ->assertOk()
        ->assertJsonPath('percent', 33);
});
