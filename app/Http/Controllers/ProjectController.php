<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\UpdateProjectRequest;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        // Set loading state
        session()->put('projects_loading', true);

        $query = Project::query()
            ->forUser(auth()->id())
            ->withCount('tasks')
            ->with(['tasks' => function ($query) {
                $query->select('id', 'project_id', 'status');
            }]);

        // Filtering
        if ($request->has('status') && $request->status !== 'all') {
            $query->byStatus($request->status);
        }

        // Sorting
        $sortBy = $request->get('sort', 'created_at');
        $sortOrder = $request->get('order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $projects = $query->paginate(12)->withQueryString();

        // Clear loading state
        session()->forget('projects_loading');

        return Inertia::render('Projects/Index', [
            'projects' => [
                'data' => $projects->items(),
                'links' => $projects->linkCollection()->toArray(),
                'meta' => [
                    'current_page' => $projects->currentPage(),
                    'from' => $projects->firstItem(),
                    'last_page' => $projects->lastPage(),
                    'path' => $projects->path(),
                    'per_page' => $projects->perPage(),
                    'to' => $projects->lastItem(),
                    'total' => $projects->total(),
                ],
            ],
            'filters' => $request->only(['status', 'sort', 'order']),
            'projects_loading' => false,
        ]);
    }

    public function create()
    {
        return Inertia::render('Projects/Create');
    }

    public function store(StoreProjectRequest $request)
    {
        session()->put('projects_loading', true);

        $project = auth()->user()->projects()->create($request->validated());

        session()->forget('projects_loading');

        return redirect()->route('projects.show', $project)
            ->with('success', 'Project created successfully.');
    }

    public function show(Project $project)
    {
        session()->put('project_loading', true);

        $this->authorize('view', $project);

        $project->load(['tasks' => function ($query) {
            $query->orderBy('created_at', 'desc');
        }]);

        session()->forget('project_loading');

        return Inertia::render('Projects/Show', [
            'project' => $project,
            'tasks' => $project->tasks,
        ]);
    }

    public function edit(Project $project)
    {
        session()->put('project_loading', true);

        $this->authorize('update', $project);

        session()->forget('project_loading');

        return Inertia::render('Projects/Edit', [
            'project' => $project,
        ]);
    }

    public function update(UpdateProjectRequest $request, Project $project)
    {
        session()->put('projects_loading', true);

        $this->authorize('update', $project);

        $project->update($request->validated());

        session()->forget('projects_loading');

        return redirect()->route('projects.show', $project)
            ->with('success', 'Project updated successfully.');
    }

    public function destroy(Project $project)
    {
        session()->put('projects_loading', true);

        $this->authorize('delete', $project);

        $project->delete();

        session()->forget('projects_loading');

        return redirect()->route('projects.index')
            ->with('success', 'Project deleted successfully.');
    }
}
