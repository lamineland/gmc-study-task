<?php

namespace App\Http\Resources;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use OpenApi\Spec as OA;

/**
 * @mixin Task
 */
#[OA\Schema(
    component: 'Task',
    required: ['id', 'title', 'status', 'priority', 'is_done'],
    properties: [
        new OA\Property(property: 'id', schema: new OA\Schema(type: 'integer', example: 1)),
        new OA\Property(property: 'title', schema: new OA\Schema(type: 'string', example: 'Write the study notes')),
        new OA\Property(property: 'description', schema: new OA\Schema(type: 'string', nullable: true, example: 'Summarize chapter 3')),
        new OA\Property(property: 'status', schema: new OA\Schema(type: 'string', enum: ['pending', 'in-progress', 'completed'], example: 'pending')),
        new OA\Property(property: 'priority', schema: new OA\Schema(type: 'string', enum: ['low', 'medium', 'high'], example: 'medium')),
        new OA\Property(property: 'is_done', schema: new OA\Schema(type: 'boolean', example: false)),
        new OA\Property(property: 'due_date', schema: new OA\Schema(type: 'string', format: 'date-time', nullable: true)),
        new OA\Property(property: 'created_at', schema: new OA\Schema(type: 'string', format: 'date-time')),
        new OA\Property(property: 'updated_at', schema: new OA\Schema(type: 'string', format: 'date-time')),
    ],
)]
class TaskResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'status' => $this->status,
            'priority' => $this->priority,
            'is_done' => $this->is_done,
            'due_date' => $this->due_date,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
