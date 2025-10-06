<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Project;
use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use Illuminate\Http\Request;
use Inertia\Inertia;

class TaskController extends Controller
{
    public function index(Request $request)
    {
        session()->put('tasks_loading', true);

        $query = Task::query()
            ->forUser(auth()->id());

        // Filtering
        if ($request->has('status') && $request->status !== 'all') {
            $query->byStatus($request->status);
        }

        if ($request->has('project_id')) {
            if ($request->project_id === 'none') {
                $query->standalone();
            } else {
                $query->byProject($request->project_id);
            }
        }

        // Sorting
        $sortBy = $request->get('sort', 'created_at');
        $sortOrder = $request->get('order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $tasks = $query->paginate(20)->withQueryString();

        // Get user's projects for filter dropdown
        $projects = Project::forUser(auth()->id())
            ->select('id', 'title')
            ->orderBy('title')
            ->get();

        session()->forget('tasks_loading');

        return Inertia::render('Tasks/Index', [
            'tasks' => [
                'data' => $tasks->items(),
                'links' => $tasks->linkCollection()->toArray(),
                'meta' => [
                    'current_page' => $tasks->currentPage(),
                    'from' => $tasks->firstItem(),
                    'last_page' => $tasks->lastPage(),
                    'path' => $tasks->path(),
                    'per_page' => $tasks->perPage(),
                    'to' => $tasks->lastItem(),
                    'total' => $tasks->total(),
                ],
            ],
            'projects' => $projects,
            'filters' => $request->only(['status', 'project_id', 'sort', 'order']),
            'tasks_loading' => false,
        ]);
    }

    public function create()
    {
        session()->put('tasks_loading', true);

        $projects = Project::forUser(auth()->id())
            ->select('id', 'title')
            ->orderBy('title')
            ->get();

        session()->forget('tasks_loading');

        return Inertia::render('Tasks/Create', [
            'projects' => $projects,
        ]);
    }

    public function store(StoreTaskRequest $request)
    {
        session()->put('tasks_loading', true);

        $task = auth()->user()->tasks()->create($request->validated());

        session()->forget('tasks_loading');

        return redirect()->route('tasks.index')
            ->with('success', 'Task created successfully.');
    }

    public function edit(Task $task)
    {
        session()->put('task_loading', true);

        $this->authorize('update', $task);

        $projects = Project::forUser(auth()->id())
            ->select('id', 'title')
            ->orderBy('title')
            ->get();

        session()->forget('task_loading');

        return Inertia::render('Tasks/Edit', [
            'task' => $task,
            'projects' => $projects,
        ]);
    }

    public function update(UpdateTaskRequest $request, Task $task)
    {
        session()->put('tasks_loading', true);

        $this->authorize('update', $task);

        $task->update($request->validated());

        session()->forget('tasks_loading');

        return redirect()->route('tasks.index')
            ->with('success', 'Task updated successfully.');
    }

    public function destroy(Task $task)
    {
        session()->put('tasks_loading', true);

        $this->authorize('delete', $task);

        $task->delete();

        session()->forget('tasks_loading');

        return redirect()->route('tasks.index')
            ->with('success', 'Task deleted successfully.');
    }
}
