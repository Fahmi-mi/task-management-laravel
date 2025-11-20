<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StoreTaskRequest;
use App\Http\Requests\Api\V1\UpdateTaskRequest;
use App\Http\Resources\Api\V1\TaskResource;
use App\Models\Task;
use App\Services\TaskService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    protected TaskService $taskService;

    public function __construct(TaskService $taskService)
    {
        $this->taskService = $taskService;
    }

    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $tasks = $this->taskService->getTasksWithRelations($user->id);

        return response()->json([
            'success' => true,
            'data' => TaskResource::collection($tasks)
        ]);
    }

    public function show(Task $task): JsonResponse
    {
        $this->authorize('view', $task);

        return response()->json([
            'success' => true,
            'data' => new TaskResource($task)
        ]);
    }

    public function store(Request $request, StoreTaskRequest $storeTaskRequest): JsonResponse
    {
        $user = $request->user();
        $data = $storeTaskRequest->validated();

        $task = $this->taskService->create($data, $user);

        return response()->json([
            'success' => true,
            'message' => 'Task created successfully.',
            'data' => new TaskResource($task)
        ], 201);
    }

    public function update(Request $request, Task $task, UpdateTaskRequest $updateTaskRequest): JsonResponse
    {
        $this->authorize('update', $task);

        $data = $updateTaskRequest->validated();
        $task = $this->taskService->update($task, $data);

        return response()->json([
            'success' => true,
            'message' => 'Task updated successfully.',
            'data' => new TaskResource($task)
        ]);
    }

    public function destroy(Task $task): JsonResponse
    {
        $this->authorize('delete', $task);

        $this->taskService->delete($task);

        return response()->json([
            'success' => true,
            'message' => 'Task deleted successfully.'
        ]);
    }

    public function getByStatus(string $status, Request $request): JsonResponse
    {
        $user = $request->user();

        // Validate status
        if (!in_array($status, ['pending', 'in_progress', 'completed'])) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid status provided.'
            ], 400);
        }

        $tasks = $this->taskService->getTasksByStatus($user->id, $status);

        return response()->json([
            'success' => true,
            'data' => TaskResource::collection($tasks)
        ]);
    }
}
