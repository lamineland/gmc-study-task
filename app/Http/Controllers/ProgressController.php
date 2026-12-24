<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Support\Progress;
use Illuminate\Http\JsonResponse;
use OpenApi\Spec as OA;

class ProgressController extends Controller
{
    /**
     * Show the share of completed tasks.
     */
    #[OA\Operation\Get(
        path: '/api/progress',
        operationId: 'showProgress',
        summary: 'Show task progress',
        tags: ['Tasks'],
        responses: [
            new OA\Response(response: 200, description: 'Completion percentage'),
        ],
    )]
    public function show(): JsonResponse
    {
        return response()->json([
            'percent' => Progress::percent(
                Task::query()->where('is_done', true)->count(),
                Task::query()->count(),
            ),
        ]);
    }
}
