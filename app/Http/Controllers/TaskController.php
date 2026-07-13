<?php
// +------------------------------------------------------------------------+
// | @author Ahmadou Ndoung (hasman16)
// | @author_url 1: http://www.hasmandesign.com
// | @author_email: hasman16@gmail.com
// +------------------------------------------------------------------------+
// | Coalition Task Mgt- The Ultimate Task Management System for Laravel
// | Copyright (c) 2026 Hasman Design LLC. All rights reserved.
// +------------------------------------------------------------------------+


namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TaskController extends Controller
{
    public function index(Request $request): View
    {
        $projects = Project::query()
            ->orderBy('name')
            ->get();

        $selectedProjectId = (int) $request->integer('project_id', (int) optional($projects->first())->id);

        $tasks = Task::query()
            ->when($selectedProjectId > 0, fn ($query) => $query->where('project_id', $selectedProjectId))
            ->orderBy('priority')
            ->get();

        return view('tasks.index', [
            'projects' => $projects,
            'tasks' => $tasks,
            'selectedProjectId' => $selectedProjectId,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'project_id' => ['required', 'integer', 'exists:projects,id'],
            'name' => ['required', 'string', 'max:255'],
        ]);

        $nextPriority = (int) Task::query()
            ->where('project_id', $validated['project_id'])
            ->max('priority') + 1;

        Task::query()->create([
            'project_id' => $validated['project_id'],
            'name' => $validated['name'],
            'priority' => $nextPriority,
        ]);

        return redirect()
            ->route('tasks.index', ['project_id' => $validated['project_id']])
            ->with('status', 'Task created successfully.');
    }

    public function update(Request $request, Task $task): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $task->update([
            'name' => $validated['name'],
        ]);

        return redirect()
            ->route('tasks.index', ['project_id' => $task->project_id])
            ->with('status', 'Task updated successfully.');
    }

    public function destroy(Task $task): RedirectResponse
    {
        $projectId = $task->project_id;

        $task->delete();
        $this->normalizeProjectPriorities($projectId);

        return redirect()
            ->route('tasks.index', ['project_id' => $projectId])
            ->with('status', 'Task deleted successfully.');
    }

    public function reorder(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'project_id' => ['required', 'integer', 'exists:projects,id'],
            'task_ids' => ['required', 'array', 'min:1'],
            'task_ids.*' => ['required', 'integer'],
        ]);

        $projectId = (int) $validated['project_id'];
        $taskIds = array_values(array_map('intval', $validated['task_ids']));

        $matchingTaskCount = Task::query()
            ->where('project_id', $projectId)
            ->whereIn('id', $taskIds)
            ->count();

        if ($matchingTaskCount !== count($taskIds)) {
            return response()->json([
                'message' => 'Invalid task list for this project.',
            ], 422);
        }

        DB::transaction(function () use ($taskIds): void {
            foreach ($taskIds as $index => $taskId) {
                Task::query()
                    ->where('id', $taskId)
                    ->update(['priority' => $index + 1]);
            }
        });

        return response()->json([
            'message' => 'Task order updated successfully.',
        ]);
    }

    protected function normalizeProjectPriorities(int $projectId): void
    {
        $tasks = Task::query()
            ->where('project_id', $projectId)
            ->orderBy('priority')
            ->orderBy('id')
            ->get();

        foreach ($tasks as $index => $task) {
            $task->update([
                'priority' => $index + 1,
            ]);
        }
    }
}
