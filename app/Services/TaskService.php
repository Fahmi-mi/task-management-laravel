<?php

namespace App\Services;

use App\Jobs\SendTaskCreatedNotification;
use App\Models\Task;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;

class TaskService
{
    public function create(array $data, User $user): Task
    {
        return DB::transaction(function () use ($data, $user) {
            $task = Task::create([
                'user_id' => $user->id,
                ...$data
            ]);

            SendTaskCreatedNotification::dispatch($task);

            return $task;
        });
    }

    public function update(Task $task, array $data): Task
    {
        return DB::transaction(function () use ($task, $data) {
            $task->update($data);

            Cache::forget('task_categories');

            return $task;
        });
    }

    public function delete(Task $task): bool
    {
        return DB::transaction(function () use ($task) {
            $task->delete();
            return true;
        });
    }

    public function getTasksWithRelations($userId, array $relations = ['user', 'category'])
    {
        return Task::with($relations)
            ->where('user_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function getTasksByStatus($userId, $status, array $relations = ['user', 'category'])
    {
        return Task::with($relations)
            ->where('user_id', $userId)
            ->where('status', $status)
            ->orderBy('created_at', 'desc')
            ->get();
    }
}