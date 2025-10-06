<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        session()->put('dashboard_loading', true);

        $userId = auth()->id();

        // Statistics
        $stats = [
            'projects' => [
                'total' => Project::forUser($userId)->count(),
                'planned' => Project::forUser($userId)->byStatus('planned')->count(),
                'on_hold' => Project::forUser($userId)->byStatus('on_hold')->count(),
                'ongoing' => Project::forUser($userId)->byStatus('ongoing')->count(),
                'done' => Project::forUser($userId)->byStatus('done')->count(),
            ],
            'tasks' => [
                'total' => Task::forUser($userId)->count(),
                'planned' => Task::forUser($userId)->byStatus('planned')->count(),
                'on_hold' => Task::forUser($userId)->byStatus('on_hold')->count(),
                'ongoing' => Task::forUser($userId)->byStatus('ongoing')->count(),
                'done' => Task::forUser($userId)->byStatus('done')->count(),
            ],
        ];

        // Today's tasks
        $todaysTasks = Task::forUser($userId)
            ->where('due_date', '<=', now()->endOfDay())
            ->where('status', '!=', 'done')
            ->orderBy('due_date')
            ->get();

        // Upcoming items (next 7 days)
        $upcoming = [
            'projects' => Project::forUser($userId)
                ->whereBetween('due_date', [now()->addDay(), now()->addDays(7)])
                ->where('status', '!=', 'done')
                ->orderBy('due_date')
                ->limit(5)
                ->get(),
            'tasks' => Task::forUser($userId)
                ->whereBetween('due_date', [now()->addDay(), now()->addDays(7)])
                ->where('status', '!=', 'done')
                ->orderBy('due_date')
                ->limit(5)
                ->get(),
        ];

        // Overdue items
        $overdue = [
            'projects' => Project::forUser($userId)
                ->where('due_date', '<', now()->startOfDay())
                ->where('status', '!=', 'done')
                ->count(),
            'tasks' => Task::forUser($userId)
                ->where('due_date', '<', now()->startOfDay())
                ->where('status', '!=', 'done')
                ->count(),
        ];

        // Recent activity (last 7 days, updated or created)
        $recentTasks = Task::forUser($userId)
            ->where(function ($query) {
                $query->where('updated_at', '>=', now()->subDays(7))
                    ->orWhere('created_at', '>=', now()->subDays(7));
            })
            ->orderBy('updated_at', 'desc')
            ->limit(10)
            ->get();

        // Tasks grouped by status
        $tasksByStatus = [
            'planned' => Task::forUser($userId)->byStatus('planned')->orderBy('created_at', 'desc')->limit(5)->get(),
            'ongoing' => Task::forUser($userId)->byStatus('ongoing')->orderBy('updated_at', 'desc')->limit(5)->get(),
            'on_hold' => Task::forUser($userId)->byStatus('on_hold')->orderBy('updated_at', 'desc')->limit(5)->get(),
        ];

        session()->forget('dashboard_loading');

        return Inertia::render('Dashboard', [
            'stats' => $stats,
            'todaysTasks' => $todaysTasks,
            'upcoming' => $upcoming,
            'overdue' => $overdue,
            'recentTasks' => $recentTasks,
            'tasksByStatus' => $tasksByStatus,
            'dashboard_loading' => false,
        ]);
    }
}
