<?php

namespace Tests\Unit;

use App\Models\Task;
use App\Models\User;
use App\Services\TaskService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class TaskServiceTest extends TestCase
{
    use RefreshDatabase;

    protected TaskService $taskService;
    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->taskService = new TaskService();
        $this->user = User::factory()->create();
    }

    public function test_can_create_task(): void
    {
        $data = [
            'title' => 'Test Task',
            'description' => 'Test Description',
            'status' => 'pending'
        ];

        $task = $this->taskService->create($data, $this->user);

        $this->assertInstanceOf(Task::class, $task);
        $this->assertEquals($this->user->id, $task->user_id);
        $this->assertEquals('Test Task', $task->title);
    }

    public function test_can_update_task(): void
    {
        $task = Task::factory()->create(['user_id' => $this->user->id]);

        $updatedData = [
            'title' => 'Updated Title',
            'description' => 'Updated Description'
        ];

        $updatedTask = $this->taskService->update($task, $updatedData);

        $this->assertEquals('Updated Title', $updatedTask->title);
        $this->assertEquals('Updated Description', $updatedTask->description);
    }

    public function test_can_delete_task(): void
    {
        $task = Task::factory()->create(['user_id' => $this->user->id]);

        $result = $this->taskService->delete($task);

        $this->assertTrue($result);
        $this->assertSoftDeleted('tasks', ['id' => $task->id]);
    }
}