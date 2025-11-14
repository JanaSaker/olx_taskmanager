<?php

namespace App\Http\Controllers;

use App\Http\Requests\TaskStoreRequest;
use App\Http\Requests\TaskUpdateRequest;
use App\Http\Resources\TaskResource;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class TaskController extends Controller
{
    // GET /api/tasks
    public function index(Request $request)
    {
        $status = $request->query('status');
        $userId = $request->query('user');

        // Unique cache key for filters
        $cacheKey = 'tasks_' . md5(json_encode([
            'status' => $status,
            'user'   => $userId
        ]));

        $tasks = Cache::tags(['tasks'])->remember($cacheKey, 60, function () use ($status, $userId) {
            return Task::with('user')
                ->when($status, fn($q) => $q->where('status', $status))
                ->when($userId, fn($q) => $q->where('user_id', $userId))
                ->get();
        });

        return TaskResource::collection($tasks);
    }

    // POST /api/tasks
    public function store(TaskStoreRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = $request->user()->id;

        $task = Task::create($data);

        Cache::tags(['tasks'])->flush(); // clear only task caches

        return new TaskResource($task->fresh()->load('user'));
    }

    // GET /api/tasks/{id}
    public function show(Task $task)
    {
        return new TaskResource($task->load(['user', 'comments.user']));
    }

    // PUT /api/tasks/{id}
    public function update(TaskUpdateRequest $request, Task $task)
    {
        $task->update($request->validated());

        Cache::tags(['tasks'])->flush();

        return new TaskResource($task->fresh()->load('user'));
    }

    // DELETE /api/tasks/{id}
    public function destroy(Task $task)
    {
        $task->delete();

        Cache::tags(['tasks'])->flush();

        return response()->json(null, 204);
    }
}
