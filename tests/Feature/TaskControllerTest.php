<?php

use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use App\Models\Task;

describe('index', function () {
    it('returns a paginated list of tasks', function () {
        $olderTask = Task::factory()->create([
            'title' => 'Older task',
            'created_at' => now()->subDay(),
        ]);
        $newerTask = Task::factory()->create([
            'title' => 'Newer task',
            'created_at' => now(),
        ]);

        $response = $this->getJson('/api/tasks');

        $response->assertOk()
            ->assertJsonPath('data.0.id', $newerTask->id)
            ->assertJsonPath('data.0.title', 'Newer task')
            ->assertJsonPath('data.1.id', $olderTask->id)
            ->assertJsonStructure([
                'data' => [
                    [
                        'id',
                        'title',
                        'description',
                        'status',
                        'priority',
                        'is_done',
                        'due_date',
                        'created_at',
                        'updated_at',
                    ],
                ],
                'links',
                'meta',
            ]);
    });

    it('returns an empty list when no tasks exist', function () {
        $response = $this->getJson('/api/tasks');

        $response->assertOk()
            ->assertJsonPath('data', []);
    });

    it('filters pending tasks', function () {
        $pendingTask = Task::factory()->pending()->create([
            'title' => 'Still open',
        ]);
        Task::factory()->completed()->create([
            'title' => 'Already done',
        ]);

        $response = $this->getJson('/api/tasks?pending=1');

        $response->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $pendingTask->id)
            ->assertJsonPath('data.0.title', 'Still open');
    });

    it('returns completed tasks when pending is false', function () {
        $pendingTask = Task::factory()->pending()->create([
            'title' => 'Still open',
            'created_at' => now()->subDay(),
        ]);
        $completedTask = Task::factory()->completed()->create([
            'title' => 'Already done',
            'created_at' => now(),
        ]);

        $response = $this->getJson('/api/tasks?pending=0');

        $response->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('data.0.id', $completedTask->id)
            ->assertJsonPath('data.1.id', $pendingTask->id);
    });

    it('returns 422 when the pending filter is invalid', function () {
        $response = $this->getJson('/api/tasks?pending=maybe');

        $response->assertUnprocessable()
            ->assertJsonValidationErrors([
                'pending' => 'The pending field must be true or false.',
            ]);
    });

    it('pretty prints the task list', function () {
        Task::factory()->create([
            'title' => 'Visible task',
        ]);

        $response = $this->getJson('/api/tasks');

        $response->assertOk();

        expect($response->getContent())->toContain("\n");
        expect($response->json('data.0.title'))->toBe('Visible task');
    });
});

describe('show', function () {
    it('returns a task', function () {
        $task = Task::factory()->create([
            'title' => 'Read the docs',
            'status' => TaskStatus::Pending,
            'priority' => TaskPriority::High,
        ]);

        $response = $this->getJson("/api/tasks/{$task->id}");

        $response->assertOk()
            ->assertJsonPath('data.id', $task->id)
            ->assertJsonPath('data.title', 'Read the docs')
            ->assertJsonPath('data.status', 'pending')
            ->assertJsonPath('data.priority', 'high');
    });

    it('returns 404 when the task does not exist', function () {
        $response = $this->getJson('/api/tasks/999');

        $response->assertNotFound();
    });
});

describe('store', function () {
    it('creates a task and returns 201', function () {
        $payload = [
            'title' => 'Finish Laravel API',
            'description' => 'Ship the tasks CRUD',
            'status' => 'in-progress',
            'priority' => 'high',
            'due_date' => '2026-12-31 18:00:00',
        ];

        $response = $this->postJson('/api/tasks', $payload);

        $response->assertCreated()
            ->assertJsonPath('data.title', 'Finish Laravel API')
            ->assertJsonPath('data.description', 'Ship the tasks CRUD')
            ->assertJsonPath('data.status', 'in-progress')
            ->assertJsonPath('data.priority', 'high');

        $this->assertDatabaseHas('tasks', [
            'title' => 'Finish Laravel API',
            'description' => 'Ship the tasks CRUD',
            'status' => 'in-progress',
            'priority' => 'high',
        ]);
    });

    it('applies default status and priority when they are omitted', function () {
        $response = $this->postJson('/api/tasks', [
            'title' => 'Defaulted task',
        ]);

        $response->assertCreated()
            ->assertJsonPath('data.status', 'pending')
            ->assertJsonPath('data.priority', 'medium');

        $this->assertDatabaseHas('tasks', [
            'title' => 'Defaulted task',
            'status' => 'pending',
            'priority' => 'medium',
        ]);
    });

    it('returns 422 when the title is missing', function () {
        $response = $this->postJson('/api/tasks', [
            'description' => 'No title provided',
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors([
                'title' => 'The title field is required.',
            ]);

        $this->assertDatabaseCount('tasks', 0);
    });

    it('returns 422 when the status is invalid', function () {
        $response = $this->postJson('/api/tasks', [
            'title' => 'Invalid status',
            'status' => 'archived',
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors([
                'status' => 'The selected status is invalid.',
            ]);

        $this->assertDatabaseCount('tasks', 0);
    });
});

describe('update', function () {
    it('updates a task', function () {
        $task = Task::factory()->pending()->create([
            'title' => 'Original title',
            'priority' => TaskPriority::Low,
        ]);

        $response = $this->patchJson("/api/tasks/{$task->id}", [
            'title' => 'Updated title',
            'status' => 'completed',
            'priority' => 'high',
        ]);

        $response->assertOk()
            ->assertJsonPath('data.title', 'Updated title')
            ->assertJsonPath('data.status', 'completed')
            ->assertJsonPath('data.priority', 'high');

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'Updated title',
            'status' => 'completed',
            'priority' => 'high',
        ]);
    });

    it('returns 422 when the title is empty', function () {
        $task = Task::factory()->create([
            'title' => 'Keep me',
        ]);

        $response = $this->patchJson("/api/tasks/{$task->id}", [
            'title' => '',
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors([
                'title' => 'The title field is required.',
            ]);

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'title' => 'Keep me',
        ]);
    });

    it('returns 404 when updating a missing task', function () {
        $response = $this->patchJson('/api/tasks/999', [
            'title' => 'Missing',
        ]);

        $response->assertNotFound();
    });
});

describe('destroy', function () {
    it('deletes a task and returns 204', function () {
        $task = Task::factory()->create();

        $response = $this->deleteJson("/api/tasks/{$task->id}");

        $response->assertNoContent();

        $this->assertModelMissing($task);
    });

    it('returns 404 when deleting a missing task', function () {
        $response = $this->deleteJson('/api/tasks/999');

        $response->assertNotFound();
    });
});
