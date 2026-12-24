<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Http\Resources\TaskResource;
use App\Models\Task;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use OpenApi\Spec as OA;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    #[OA\Operation\Get(
        path: '/api/tasks',
        operationId: 'listTasks',
        summary: 'List tasks',
        tags: ['Tasks'],
        parameters: [
            new OA\Parameter\Query(
                name: 'pending',
                description: 'When true, return only unfinished tasks',
                schema: new OA\Schema(type: 'boolean'),
            ),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Paginated list of tasks'),
        ],
    )]
    public function index(Request $request): AnonymousResourceCollection
    {
        $request->validate([
            'pending' => ['sometimes', 'boolean'],
        ]);

        $tasks = Task::query()
            ->when($request->boolean('pending'), fn ($query) => $query->where('is_done', false))
            ->latest()
            ->orderByDesc('id')
            ->paginate();

        return TaskResource::collection($tasks);
    }

    /**
     * Store a newly created resource in storage.
     */
    #[OA\Operation\Post(
        path: '/api/tasks',
        operationId: 'createTask',
        summary: 'Create a task',
        tags: ['Tasks'],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\Schema(
                required: ['title'],
                properties: [
                    new OA\Property(property: 'title', schema: new OA\Schema(type: 'string', maxLength: 200)),
                    new OA\Property(property: 'description', schema: new OA\Schema(type: 'string', maxLength: 2000, nullable: true)),
                    new OA\Property(property: 'status', schema: new OA\Schema(type: 'string', enum: ['pending', 'in-progress', 'completed'])),
                    new OA\Property(property: 'priority', schema: new OA\Schema(type: 'string', enum: ['low', 'medium', 'high'])),
                    new OA\Property(property: 'due_date', schema: new OA\Schema(type: 'string', format: 'date-time', nullable: true)),
                ],
            ),
        ),
        responses: [
            new OA\Response(response: 201, description: 'Task created'),
            new OA\Response(response: 422, description: 'Validation error'),
        ],
    )]
    public function store(StoreTaskRequest $request): JsonResponse
    {
        $task = Task::query()->create($request->validated());

        return (new TaskResource($task))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Display the specified resource.
     */
    #[OA\Operation\Get(
        path: '/api/tasks/{task}',
        operationId: 'showTask',
        summary: 'Show a task',
        tags: ['Tasks'],
        parameters: [
            new OA\Parameter\Path(name: 'task', schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Task details'),
            new OA\Response(response: 404, description: 'Task not found'),
        ],
    )]
    public function show(Task $task): TaskResource
    {
        return new TaskResource($task);
    }

    /**
     * Update the specified resource in storage.
     */
    #[OA\Operation\Put(
        path: '/api/tasks/{task}',
        operationId: 'replaceTask',
        summary: 'Update a task',
        tags: ['Tasks'],
        parameters: [
            new OA\Parameter\Path(name: 'task', schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\Schema(
                properties: [
                    new OA\Property(property: 'title', schema: new OA\Schema(type: 'string', maxLength: 200)),
                    new OA\Property(property: 'description', schema: new OA\Schema(type: 'string', maxLength: 2000, nullable: true)),
                    new OA\Property(property: 'status', schema: new OA\Schema(type: 'string', enum: ['pending', 'in-progress', 'completed'])),
                    new OA\Property(property: 'priority', schema: new OA\Schema(type: 'string', enum: ['low', 'medium', 'high'])),
                    new OA\Property(property: 'due_date', schema: new OA\Schema(type: 'string', format: 'date-time', nullable: true)),
                ],
            ),
        ),
        responses: [
            new OA\Response(response: 200, description: 'Task updated'),
            new OA\Response(response: 404, description: 'Task not found'),
            new OA\Response(response: 422, description: 'Validation error'),
        ],
    )]
    #[OA\Operation\Patch(
        path: '/api/tasks/{task}',
        operationId: 'updateTask',
        summary: 'Partially update a task',
        tags: ['Tasks'],
        parameters: [
            new OA\Parameter\Path(name: 'task', schema: new OA\Schema(type: 'integer')),
        ],
        requestBody: new OA\RequestBody(
            required: true,
            content: new OA\Schema(
                properties: [
                    new OA\Property(property: 'title', schema: new OA\Schema(type: 'string', maxLength: 200)),
                    new OA\Property(property: 'description', schema: new OA\Schema(type: 'string', maxLength: 2000, nullable: true)),
                    new OA\Property(property: 'status', schema: new OA\Schema(type: 'string', enum: ['pending', 'in-progress', 'completed'])),
                    new OA\Property(property: 'priority', schema: new OA\Schema(type: 'string', enum: ['low', 'medium', 'high'])),
                    new OA\Property(property: 'due_date', schema: new OA\Schema(type: 'string', format: 'date-time', nullable: true)),
                ],
            ),
        ),
        responses: [
            new OA\Response(response: 200, description: 'Task updated'),
            new OA\Response(response: 404, description: 'Task not found'),
            new OA\Response(response: 422, description: 'Validation error'),
        ],
    )]
    public function update(UpdateTaskRequest $request, Task $task): TaskResource
    {
        $task->update($request->validated());

        return new TaskResource($task);
    }

    /**
     * Remove the specified resource from storage.
     */
    #[OA\Operation\Delete(
        path: '/api/tasks/{task}',
        operationId: 'deleteTask',
        summary: 'Delete a task',
        tags: ['Tasks'],
        parameters: [
            new OA\Parameter\Path(name: 'task', schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 204, description: 'Task deleted'),
            new OA\Response(response: 404, description: 'Task not found'),
        ],
    )]
    public function destroy(Task $task): Response
    {
        $task->delete();

        return response()->noContent();
    }

    /**
     * Mark the specified task as done.
     */
    #[OA\Operation\Patch(
        path: '/api/tasks/{task}/done',
        operationId: 'markTaskDone',
        summary: 'Mark a task as done',
        tags: ['Tasks'],
        parameters: [
            new OA\Parameter\Path(name: 'task', schema: new OA\Schema(type: 'integer')),
        ],
        responses: [
            new OA\Response(response: 200, description: 'Task marked as done'),
            new OA\Response(response: 404, description: 'Task not found'),
        ],
    )]
    public function markDone(Task $task): TaskResource
    {
        $task->markDone();

        return new TaskResource($task);
    }
}
