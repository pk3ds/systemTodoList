# Todo List Application - Project Plan

## PROGRESS TRACKER

### ✓ Completed

- [ ] Database migrations created
- [ ] Models and relationships defined
- [ ] Controllers implemented
- [ ] Inertia pages built
- [ ] Authentication integrated

### 🚧 In Progress

- [ ]

### 📋 Next Up

- [ ] Create database migrations
- [ ] Build Project model
- [ ] Build Task model

### ❓ Questions/Blockers

-

---

## PROJECT OVERVIEW

**Stack:** Laravel + Vue.js + Inertia.js  
**Goal:** Build a full-featured todo list app with project management capabilities

**Core Features:**

1. Users can only view their own projects and tasks
2. 1 project can have multiple tasks
3. 1 task can be linked to a project or standalone (no project)
4. Status options: Planned / On Hold / Ongoing / Done
5. Due dates for both projects and tasks

---

## TECH STACK

### Backend

- **Framework:** Laravel 11.x
- **Database:** MySQL / PostgreSQL
- **Authentication:** Laravel Breeze (Inertia + Vue)
- **Authorization:** Laravel Policies
- **API Pattern:** Inertia.js (No traditional REST API)

### Frontend

- **Framework:** Vue 3 (Composition API)
- **Router:** Inertia.js (Server-side routing)
- **State Management:** Inertia shared data + Vue composables
- **Forms:** Inertia forms with validation
- **UI Components:** Tailwind CSS + Headless UI (or your existing component library)
- **Icons:** Heroicons / Font Awesome

### Key Inertia Concepts

- Server-side routing (Laravel routes)
- No Axios/API calls needed (Inertia handles it)
- Automatic CSRF protection
- Shared data for global state
- Form helper with progress, errors, and processing states

---

## CONSTRAINTS

- Use Inertia.js for all page navigation (no traditional API endpoints)
- Leverage Laravel Breeze authentication scaffolding
- Follow Inertia best practices (server-side routing, props, shared data)
- Use Vue 3 Composition API with `<script setup>`
- Maintain SPA-like experience without API calls
- Use existing Tailwind CSS configuration

---

## DATABASE SCHEMA

### Projects Table

```sql
CREATE TABLE projects (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT UNSIGNED NOT NULL,
    title VARCHAR(255) NOT NULL,
    description TEXT NULL,
    status ENUM('planned','on_hold','ongoing','done') DEFAULT 'planned',
    due_date DATE NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,

    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_status (status),
    INDEX idx_due_date (due_date)
);
```

### Tasks Table

```sql
CREATE TABLE tasks (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT UNSIGNED NOT NULL,
    project_id BIGINT UNSIGNED NULL,
    title VARCHAR(255) NOT NULL,
    description TEXT NULL,
    status ENUM('planned','on_hold','ongoing','done') DEFAULT 'planned',
    due_date DATE NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,

    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (project_id) REFERENCES projects(id) ON DELETE SET NULL,
    INDEX idx_user_id (user_id),
    INDEX idx_project_id (project_id),
    INDEX idx_status (status),
    INDEX idx_due_date (due_date)
);
```

**Key Relationships:**

- User → Projects (one-to-many)
- User → Tasks (one-to-many)
- Project → Tasks (one-to-many, optional)
- When project deleted: tasks become standalone (project_id = NULL)

---

## BACKEND DELIVERABLES

### 1. Installation & Setup

```bash
# If starting fresh
composer create-project laravel/laravel todo-app
cd todo-app

# Install Breeze with Inertia + Vue
composer require laravel/breeze --dev
php artisan breeze:install vue

# Install dependencies
npm install
php artisan migrate
```

**Checklist:**

- [ ] Laravel Breeze installed with Inertia + Vue
- [ ] Authentication working (login/register)
- [ ] Tailwind CSS configured
- [ ] Vite running (`npm run dev`)

### 2. Database Migrations

```bash
php artisan make:migration create_projects_table
php artisan make:migration create_tasks_table
```

**Migration Example: `create_projects_table.php`**

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->text('description')->nullable();
            $table->enum('status', ['planned', 'on_hold', 'ongoing', 'done'])->default('planned');
            $table->date('due_date')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'status']);
            $table->index('due_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
```

**Migration Example: `create_tasks_table.php`**

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('project_id')->nullable()->constrained()->onDelete('set null');
            $table->string('title');
            $table->text('description')->nullable();
            $table->enum('status', ['planned', 'on_hold', 'ongoing', 'done'])->default('planned');
            $table->date('due_date')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'status']);
            $table->index('project_id');
            $table->index('due_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
```

**Checklist:**

- [ ] Create projects migration
- [ ] Create tasks migration
- [ ] Run migrations (`php artisan migrate`)
- [ ] Verify tables in database

### 3. Models

#### Project Model (`app/Models/Project.php`)

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'status',
        'due_date',
    ];

    protected $casts = [
        'due_date' => 'date',
    ];

    protected $appends = [
        'is_overdue',
        'tasks_count',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }

    // Computed attribute
    public function getIsOverdueAttribute(): bool
    {
        return $this->due_date && $this->due_date->isPast() && $this->status !== 'done';
    }

    public function getTasksCountAttribute(): int
    {
        return $this->tasks()->count();
    }

    // Scopes
    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }
}
```

#### Task Model (`app/Models/Task.php`)

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'status',
        'project_id',
        'due_date',
    ];

    protected $casts = [
        'due_date' => 'date',
    ];

    protected $appends = [
        'is_overdue',
    ];

    protected $with = ['project:id,title']; // Eager load project title

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    // Computed attribute
    public function getIsOverdueAttribute(): bool
    {
        return $this->due_date && $this->due_date->isPast() && $this->status !== 'done';
    }

    // Scopes
    public function scopeForUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeByProject($query, $projectId)
    {
        return $query->where('project_id', $projectId);
    }

    public function scopeStandalone($query)
    {
        return $query->whereNull('project_id');
    }
}
```

#### Update User Model (`app/Models/User.php`)

```php
// Add these methods to User model

public function projects()
{
    return $this->hasMany(Project::class);
}

public function tasks()
{
    return $this->hasMany(Task::class);
}
```

**Checklist:**

- [ ] Create Project model
- [ ] Create Task model
- [ ] Update User model with relationships
- [ ] Test relationships in Tinker
- [ ] Add computed attributes (is_overdue)
- [ ] Add query scopes

### 4. Policies (Authorization)

```bash
php artisan make:policy ProjectPolicy --model=Project
php artisan make:policy TaskPolicy --model=Task
```

#### Project Policy (`app/Policies/ProjectPolicy.php`)

```php
<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\User;

class ProjectPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Project $project): bool
    {
        return $user->id === $project->user_id;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Project $project): bool
    {
        return $user->id === $project->user_id;
    }

    public function delete(User $user, Project $project): bool
    {
        return $user->id === $project->user_id;
    }
}
```

#### Task Policy (`app/Policies/TaskPolicy.php`)

```php
<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\User;

class TaskPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Task $task): bool
    {
        return $user->id === $task->user_id;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Task $task): bool
    {
        return $user->id === $task->user_id;
    }

    public function delete(User $user, Task $task): bool
    {
        return $user->id === $task->user_id;
    }
}
```

**Checklist:**

- [ ] Create ProjectPolicy
- [ ] Create TaskPolicy
- [ ] Implement all authorization methods
- [ ] Test policies in controllers

### 5. Form Requests (Validation)

```bash
php artisan make:request StoreProjectRequest
php artisan make:request UpdateProjectRequest
php artisan make:request StoreTaskRequest
php artisan make:request UpdateTaskRequest
```

#### Store Project Request

```php
<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'in:planned,on_hold,ongoing,done'],
            'due_date' => ['nullable', 'date', 'after_or_equal:today'],
        ];
    }
}
```

#### Store Task Request

```php
<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'in:planned,on_hold,ongoing,done'],
            'project_id' => ['nullable', 'exists:projects,id'],
            'due_date' => ['nullable', 'date'],
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            // Ensure user owns the project if project_id is set
            if ($this->project_id) {
                $project = \App\Models\Project::find($this->project_id);
                if ($project && $project->user_id !== auth()->id()) {
                    $validator->errors()->add('project_id', 'Invalid project selected.');
                }
            }
        });
    }
}
```

**Checklist:**

- [ ] Create all form requests
- [ ] Add validation rules
- [ ] Add custom validation logic
- [ ] Test validation messages

### 6. Controllers (Inertia)

```bash
php artisan make:controller ProjectController
php artisan make:controller TaskController
php artisan make:controller DashboardController
```

#### Project Controller (`app/Http/Controllers/ProjectController.php`)

```php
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
        $query = Project::query()
            ->forUser(auth()->id())
            ->withCount('tasks');

        // Filtering
        if ($request->has('status') && $request->status !== 'all') {
            $query->byStatus($request->status);
        }

        // Sorting
        $sortBy = $request->get('sort', 'created_at');
        $sortOrder = $request->get('order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $projects = $query->paginate(12)->withQueryString();

        return Inertia::render('Projects/Index', [
            'projects' => $projects,
            'filters' => $request->only(['status', 'sort', 'order']),
        ]);
    }

    public function create()
    {
        return Inertia::render('Projects/Create');
    }

    public function store(StoreProjectRequest $request)
    {
        $project = auth()->user()->projects()->create($request->validated());

        return redirect()->route('projects.show', $project)
            ->with('success', 'Project created successfully.');
    }

    public function show(Project $project)
    {
        $this->authorize('view', $project);

        $project->load(['tasks' => function ($query) {
            $query->orderBy('created_at', 'desc');
        }]);

        return Inertia::render('Projects/Show', [
            'project' => $project,
            'tasks' => $project->tasks,
        ]);
    }

    public function edit(Project $project)
    {
        $this->authorize('update', $project);

        return Inertia::render('Projects/Edit', [
            'project' => $project,
        ]);
    }

    public function update(UpdateProjectRequest $request, Project $project)
    {
        $this->authorize('update', $project);

        $project->update($request->validated());

        return redirect()->route('projects.show', $project)
            ->with('success', 'Project updated successfully.');
    }

    public function destroy(Project $project)
    {
        $this->authorize('delete', $project);

        $project->delete();

        return redirect()->route('projects.index')
            ->with('success', 'Project deleted successfully.');
    }
}
```

#### Task Controller (`app/Http/Controllers/TaskController.php`)

```php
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

        return Inertia::render('Tasks/Index', [
            'tasks' => $tasks,
            'projects' => $projects,
            'filters' => $request->only(['status', 'project_id', 'sort', 'order']),
        ]);
    }

    public function create()
    {
        $projects = Project::forUser(auth()->id())
            ->select('id', 'title')
            ->orderBy('title')
            ->get();

        return Inertia::render('Tasks/Create', [
            'projects' => $projects,
        ]);
    }

    public function store(StoreTaskRequest $request)
    {
        $task = auth()->user()->tasks()->create($request->validated());

        return redirect()->route('tasks.index')
            ->with('success', 'Task created successfully.');
    }

    public function edit(Task $task)
    {
        $this->authorize('update', $task);

        $projects = Project::forUser(auth()->id())
            ->select('id', 'title')
            ->orderBy('title')
            ->get();

        return Inertia::render('Tasks/Edit', [
            'task' => $task,
            'projects' => $projects,
        ]);
    }

    public function update(UpdateTaskRequest $request, Task $task)
    {
        $this->authorize('update', $task);

        $task->update($request->validated());

        return redirect()->route('tasks.index')
            ->with('success', 'Task updated successfully.');
    }

    public function destroy(Task $task)
    {
        $this->authorize('delete', $task);

        $task->delete();

        return redirect()->route('tasks.index')
            ->with('success', 'Task deleted successfully.');
    }
}
```

#### Dashboard Controller

```php
<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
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

        // Upcoming items (next 7 days)
        $upcoming = [
            'projects' => Project::forUser($userId)
                ->whereBetween('due_date', [now(), now()->addDays(7)])
                ->where('status', '!=', 'done')
                ->orderBy('due_date')
                ->limit(5)
                ->get(),
            'tasks' => Task::forUser($userId)
                ->whereBetween('due_date', [now(), now()->addDays(7)])
                ->where('status', '!=', 'done')
                ->orderBy('due_date')
                ->limit(5)
                ->get(),
        ];

        // Overdue items
        $overdue = [
            'projects' => Project::forUser($userId)
                ->where('due_date', '<', now())
                ->where('status', '!=', 'done')
                ->count(),
            'tasks' => Task::forUser($userId)
                ->where('due_date', '<', now())
                ->where('status', '!=', 'done')
                ->count(),
        ];

        return Inertia::render('Dashboard', [
            'stats' => $stats,
            'upcoming' => $upcoming,
            'overdue' => $overdue,
        ]);
    }
}
```

**Checklist:**

- [ ] Create ProjectController
- [ ] Create TaskController
- [ ] Create DashboardController
- [ ] Implement all CRUD methods
- [ ] Add filtering and sorting
- [ ] Use policies for authorization
- [ ] Return Inertia responses

### 7. Routes (`routes/web.php`)

```php
<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('projects', ProjectController::class);
    Route::resource('tasks', TaskController::class);
});

require __DIR__.'/auth.php';
```

**Checklist:**

- [ ] Define all routes
- [ ] Apply auth middleware
- [ ] Test route generation
- [ ] Verify route names

---

## FRONTEND DELIVERABLES

### 1. Directory Structure

```
resources/js/
├── Pages/
│   ├── Dashboard.vue                 // Dashboard overview
│   ├── Projects/
│   │   ├── Index.vue                // List all projects
│   │   ├── Show.vue                 // Project detail with tasks
│   │   ├── Create.vue               // Create project form
│   │   └── Edit.vue                 // Edit project form
│   └── Tasks/
│       ├── Index.vue                // List all tasks
│       ├── Create.vue               // Create task form
│       └── Edit.vue                 // Edit task form
├── Components/
│   ├── Projects/
│   │   ├── ProjectCard.vue          // Project summary card
│   │   └── ProjectStats.vue         // Project statistics
│   ├── Tasks/
│   │   ├── TaskItem.vue             // Individual task item
│   │   └── TaskList.vue             // Task list component
│   ├── UI/
│   │   ├── StatusBadge.vue          // Status indicator
│   │   ├── DatePicker.vue           // Due date selector
│   │   ├── ConfirmDialog.vue        // Delete confirmation
│   │   ├── EmptyState.vue           // No data placeholder
│   │   └── FilterBar.vue            // Filtering controls
│   └── Layout/
│       ├── AppLayout.vue            // Main application layout
│       └── Sidebar.vue              // Navigation sidebar
├── Composables/
│   ├── useStatusColors.js           // Status color mapping
│   ├── useDateFormatting.js         // Date utilities
│   └── useFilters.js                // Filter management
└── app.js                           // Inertia setup
```

**Checklist:**

- [ ] Create all page components
- [ ] Create reusable UI components
- [ ] Create composables
- [ ] Organize files properly

### 2. Key Inertia Concepts to Implement

#### Shared Data (app/Http/Middleware/HandleInertiaRequests.php)

```php
public function share(Request $request): array
{
    return [
        ...parent::share($request),
        'auth' => [
            'user' => $request->user(),
        ],
        'flash' => [
            'success' => fn () => $request->session()->get('success'),
            'error' => fn () => $request->session()->get('error'),
        ],
        'statusOptions' => [
            ['value' => 'planned', 'label' => 'Planned'],
            ['value' => 'on_hold', 'label' => 'On Hold'],
            ['value' => 'ongoing', 'label' => 'Ongoing'],
            ['value' => 'done', 'label' => 'Done'],
        ],
    ];
}
```

#### Using Inertia Forms (Example Component)

```vue
<script setup>
import { useForm } from '@inertiajs/vue3';

const form = useForm({
    title: '',
    description: '',
    status: 'planned',
    due_date: null,
});

const submit = () => {
    form.post(route('projects.store'), {
        onSuccess: () => form.reset(),
    });
};
</script>

<template>
    <form @submit.prevent="submit">
        <input v-model="form.title" />
        <span v-if="form.errors.title">{{ form.errors.title }}</span>

        <button type="submit" :disabled="form.processing">
            {{ form.processing ? 'Saving...' : 'Save' }}
        </button>
    </form>
</template>
```

**Checklist:**

- [ ] Configure shared data
- [ ] Implement Inertia forms
- [ ] Handle form validation errors
- [ ] Show loading states
- [ ] Display flash messages

### 3. Sample Components

#### StatusBadge.vue

```vue
<script setup>
import { computed } from 'vue';

const props = defineProps({
    status: {
        type: String,
        required: true,
        validator: (value) =>
            ['planned', 'on_hold', 'ongoing', 'done'].includes(value),
    },
});

const statusConfig = {
    planned: { label: 'Planned', color: 'bg-blue-100 text-blue-800' },
    on_hold: { label: 'On Hold', color: 'bg-yellow-100 text-yellow-800' },
    ongoing: { label: 'Ongoing', color: 'bg-green-100 text-green-800' },
    done: { label: 'Done', color: 'bg-gray-100 text-gray-800' },
};

const config = computed(() => statusConfig[props.status]);
</script>

<template>
    <span
        :class="config.color"
        class="rounded-full px-2 py-1 text-xs font-medium"
    >
        {{ config.label }}
    </span>
</template>
```

#### ProjectCard.vue

```vue
<script setup>
import { Link } from '@inertiajs/vue3';
import StatusBadge from '@/Components/UI/StatusBadge.vue';

defineProps({
    project: {
        type: Object,
        required: true,
    },
});
</script>

<template>
    <Link
        :href="route('projects.show', project.id)"
        class="block rounded-lg bg-white p-6 shadow transition hover:shadow-md"
    >
        <div class="mb-4 flex items-start justify-between">
            <h3 class="text-lg font-semibold text-gray-900">
                {{ project.title }}
            </h3>
            <StatusBadge :status="project.status" />
        </div>

        <p
            v-if="project.description"
            class="mb-4 line-clamp-2 text-sm text-gray-600"
        >
            {{ project.description }}
        </p>

        <div class="flex items-center justify-between text-sm text-gray-500">
            <span>{{ project.tasks_count }} tasks</span>
            <span
                v-if="project.due_date"
                :class="{ 'text-red-600': project.is_overdue }"
            >
                Due: {{ formatDate(project.due_date) }}
            </span>
        </div>
    </Link>
</template>
```

#### Dashboard.vue (Example)

```vue
<script setup>
import AppLayout from '@/Layouts/AppLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    stats: Object,
    upcoming: Object,
    overdue: Object,
});
</script>

<template>
    <Head title="Dashboard" />

    <AppLayout>
        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <h1 class="mb-8 text-3xl font-bold text-gray-900">Dashboard</h1>

                <!-- Stats Grid -->
                <div
                    class="mb-8 grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-4"
                >
                    <!-- Project Stats -->
                    <div class="rounded-lg bg-white p-6 shadow">
                        <h3 class="mb-2 text-sm font-medium text-gray-500">
                            Total Projects
                        </h3>
                        <p class="text-3xl font-bold text-gray-900">
                            {{ stats.projects.total }}
                        </p>
                        <div class="mt-4 flex gap-2 text-xs">
                            <span class="text-blue-600"
                                >{{ stats.projects.planned }} planned</span
                            >
                            <span class="text-green-600"
                                >{{ stats.projects.ongoing }} ongoing</span
                            >
                        </div>
                    </div>

                    <!-- Task Stats -->
                    <div class="rounded-lg bg-white p-6 shadow">
                        <h3 class="mb-2 text-sm font-medium text-gray-500">
                            Total Tasks
                        </h3>
                        <p class="text-3xl font-bold text-gray-900">
                            {{ stats.tasks.total }}
                        </p>
                        <div class="mt-4 flex gap-2 text-xs">
                            <span class="text-blue-600"
                                >{{ stats.tasks.planned }} planned</span
                            >
                            <span class="text-green-600"
                                >{{ stats.tasks.ongoing }} ongoing</span
                            >
                        </div>
                    </div>

                    <!-- Overdue Items -->
                    <div class="rounded-lg bg-white p-6 shadow">
                        <h3 class="mb-2 text-sm font-medium text-gray-500">
                            Overdue
                        </h3>
                        <p class="text-3xl font-bold text-red-600">
                            {{ overdue.projects + overdue.tasks }}
                        </p>
                        <div class="mt-4 text-xs text-gray-600">
                            {{ overdue.projects }} projects,
                            {{ overdue.tasks }} tasks
                        </div>
                    </div>

                    <!-- Quick Actions -->
                    <div class="rounded-lg bg-white p-6 shadow">
                        <h3 class="mb-4 text-sm font-medium text-gray-500">
                            Quick Actions
                        </h3>
                        <div class="space-y-2">
                            <Link
                                :href="route('projects.create')"
                                class="block rounded bg-blue-600 px-4 py-2 text-center text-sm text-white hover:bg-blue-700"
                            >
                                New Project
                            </Link>
                            <Link
                                :href="route('tasks.create')"
                                class="block rounded bg-green-600 px-4 py-2 text-center text-sm text-white hover:bg-green-700"
                            >
                                New Task
                            </Link>
                        </div>
                    </div>
                </div>

                <!-- Upcoming Items -->
                <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                    <!-- Upcoming Projects -->
                    <div class="rounded-lg bg-white p-6 shadow">
                        <h2 class="mb-4 text-lg font-semibold text-gray-900">
                            Upcoming Projects
                        </h2>
                        <div
                            v-if="upcoming.projects.length > 0"
                            class="space-y-3"
                        >
                            <div
                                v-for="project in upcoming.projects"
                                :key="project.id"
                                class="flex items-center justify-between rounded bg-gray-50 p-3"
                            >
                                <Link
                                    :href="route('projects.show', project.id)"
                                    class="hover:underline"
                                >
                                    {{ project.title }}
                                </Link>
                                <span class="text-sm text-gray-600">
                                    {{ formatDate(project.due_date) }}
                                </span>
                            </div>
                        </div>
                        <p v-else class="text-sm text-gray-500">
                            No upcoming projects
                        </p>
                    </div>

                    <!-- Upcoming Tasks -->
                    <div class="rounded-lg bg-white p-6 shadow">
                        <h2 class="mb-4 text-lg font-semibold text-gray-900">
                            Upcoming Tasks
                        </h2>
                        <div v-if="upcoming.tasks.length > 0" class="space-y-3">
                            <div
                                v-for="task in upcoming.tasks"
                                :key="task.id"
                                class="flex items-center justify-between rounded bg-gray-50 p-3"
                            >
                                <div>
                                    <p class="font-medium">{{ task.title }}</p>
                                    <p
                                        v-if="task.project"
                                        class="text-xs text-gray-500"
                                    >
                                        {{ task.project.title }}
                                    </p>
                                </div>
                                <span class="text-sm text-gray-600">
                                    {{ formatDate(task.due_date) }}
                                </span>
                            </div>
                        </div>
                        <p v-else class="text-sm text-gray-500">
                            No upcoming tasks
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
```

**Checklist:**

- [ ] Build Dashboard page
- [ ] Build Projects pages (Index, Show, Create, Edit)
- [ ] Build Tasks pages (Index, Create, Edit)
- [ ] Create all reusable components
- [ ] Implement filtering and sorting UI
- [ ] Add loading states
- [ ] Add empty states
- [ ] Test all user interactions

### 4. Composables

#### useStatusColors.js

```javascript
export function useStatusColors() {
    const statusConfig = {
        planned: {
            label: 'Planned',
            bgColor: 'bg-blue-100',
            textColor: 'text-blue-800',
            borderColor: 'border-blue-200',
        },
        on_hold: {
            label: 'On Hold',
            bgColor: 'bg-yellow-100',
            textColor: 'text-yellow-800',
            borderColor: 'border-yellow-200',
        },
        ongoing: {
            label: 'Ongoing',
            bgColor: 'bg-green-100',
            textColor: 'text-green-800',
            borderColor: 'border-green-200',
        },
        done: {
            label: 'Done',
            bgColor: 'bg-gray-100',
            textColor: 'text-gray-800',
            borderColor: 'border-gray-200',
        },
    };

    const getStatusConfig = (status) => {
        return statusConfig[status] || statusConfig.planned;
    };

    return {
        statusConfig,
        getStatusConfig,
    };
}
```

#### useDateFormatting.js

```javascript
import { format, formatDistance, isPast } from 'date-fns';

export function useDateFormatting() {
    const formatDate = (date) => {
        if (!date) return null;
        return format(new Date(date), 'MMM dd, yyyy');
    };

    const formatDateRelative = (date) => {
        if (!date) return null;
        return formatDistance(new Date(date), new Date(), { addSuffix: true });
    };

    const isOverdue = (date, status) => {
        if (!date || status === 'done') return false;
        return isPast(new Date(date));
    };

    const getDaysRemaining = (date) => {
        if (!date) return null;
        const days = Math.ceil(
            (new Date(date) - new Date()) / (1000 * 60 * 60 * 24),
        );
        return days;
    };

    return {
        formatDate,
        formatDateRelative,
        isOverdue,
        getDaysRemaining,
    };
}
```

#### useFilters.js

```javascript
import { reactive } from 'vue';
import { router } from '@inertiajs/vue3';

export function useFilters(initialFilters = {}) {
    const filters = reactive({
        status: initialFilters.status || 'all',
        project_id: initialFilters.project_id || null,
        sort: initialFilters.sort || 'created_at',
        order: initialFilters.order || 'desc',
    });

    const updateFilters = (newFilters) => {
        Object.assign(filters, newFilters);
        applyFilters();
    };

    const resetFilters = () => {
        filters.status = 'all';
        filters.project_id = null;
        filters.sort = 'created_at';
        filters.order = 'desc';
        applyFilters();
    };

    const applyFilters = () => {
        const query = {};

        if (filters.status && filters.status !== 'all') {
            query.status = filters.status;
        }

        if (filters.project_id) {
            query.project_id = filters.project_id;
        }

        if (filters.sort) {
            query.sort = filters.sort;
        }

        if (filters.order) {
            query.order = filters.order;
        }

        router.get(route(route().current()), query, {
            preserveState: true,
            replace: true,
        });
    };

    return {
        filters,
        updateFilters,
        resetFilters,
        applyFilters,
    };
}
```

**Checklist:**

- [ ] Create useStatusColors composable
- [ ] Create useDateFormatting composable
- [ ] Create useFilters composable
- [ ] Test all composables
- [ ] Import and use in components

---

## INERTIA-SPECIFIC FEATURES

### 1. Preserving Scroll Position

```javascript
router.visit(url, {
    preserveScroll: true,
});
```

### 2. Partial Reloads (Only fetch specific props)

```javascript
router.reload({
    only: ['projects', 'stats'],
});
```

### 3. Form Progress Indicator

```vue
<script setup>
import { useForm } from '@inertiajs/vue3';

const form = useForm({
    /* ... */
});

// Access form.progress for file uploads
</script>

<template>
    <div v-if="form.progress">Uploading: {{ form.progress.percentage }}%</div>
</template>
```

### 4. Global Events (Loading Indicator)

```javascript
// In app.js or main layout
import { router } from '@inertiajs/vue3';

router.on('start', () => {
    // Show loading indicator
});

router.on('finish', () => {
    // Hide loading indicator
});
```

### 5. Remember Form Data (Survive page refresh)

```javascript
const form = useForm(
    {
        title: '',
        description: '',
    },
    {
        remember: true, // Remembers form state
    },
);
```

**Checklist:**

- [ ] Implement global loading indicator
- [ ] Use preserveScroll where needed
- [ ] Use partial reloads for performance
- [ ] Remember form data on create/edit pages
- [ ] Handle Inertia events properly

---

## FEATURES BREAKDOWN

### Dashboard View

**Display:**

- Total projects and tasks by status
- Overdue items count with visual warning
- Upcoming due dates (next 7 days)
- Quick action buttons (New Project, New Task)

**Checklist:**

- [ ] Statistics cards
- [ ] Upcoming items list
- [ ] Overdue warnings
- [ ] Quick actions

### Projects Management

**Features:**

- List view with cards/table
- Create new project
- Edit project details
- Delete project (with confirmation modal)
- View project details with all associated tasks
- Filter by status
- Sort by title, due date, created date
- Pagination

**Checklist:**

- [ ] Projects index page with filtering
- [ ] Project create form
- [ ] Project edit form
- [ ] Project detail page
- [ ] Delete confirmation
- [ ] Responsive card/list layout

### Tasks Management

**Features:**

- List view with all tasks
- Create new task with optional project link
- Edit task details
- Delete task (with confirmation)
- Link/unlink from project
- Filter by project, status, due date
- View standalone tasks
- Sort by title, status, due date, created date
- Pagination

**Checklist:**

- [ ] Tasks index page with filters
- [ ] Task create form with project dropdown
- [ ] Task edit form
- [ ] Delete confirmation
- [ ] Filter by "No Project"
- [ ] Inline editing (optional)

### Status Management

**Implementation:**

- Dropdown/select component
- Visual badges with color coding
- Status transition validation (optional)
- Bulk status updates (optional enhancement)

**Checklist:**

- [ ] Status select component
- [ ] StatusBadge component
- [ ] Color-coded indicators
- [ ] Status filters working

### Due Date Features

**Implementation:**

- Date picker component (use a library or custom)
- Visual indicators (green = future, red = overdue, gray = done)
- Days remaining counter
- Sort by due date
- Filter by date ranges (optional)

**Checklist:**

- [ ] Date picker integrated
- [ ] Overdue indicators (red text/badge)
- [ ] Days remaining display
- [ ] Date sorting works

---

## SUCCESS CRITERIA

### Backend ✓

- [ ] Migrations run successfully
- [ ] Models have proper relationships
- [ ] Policies authorize correctly (users can't access others' data)
- [ ] Form requests validate all inputs
- [ ] Controllers return Inertia responses
- [ ] Eager loading prevents N+1 queries
- [ ] All routes are protected with auth middleware

### Frontend ✓

- [ ] All pages render without errors
- [ ] Inertia forms work with validation
- [ ] Loading states display during requests
- [ ] Error messages show from backend validation
- [ ] Success flash messages appear
- [ ] Responsive design on mobile/tablet/desktop
- [ ] Empty states for no data
- [ ] Confirm dialogs for destructive actions

### Data Integrity ✓

- [ ] Users can only see their own data
- [ ] Deleting project sets tasks' project_id to NULL
- [ ] Due dates validate correctly
- [ ] Status transitions save properly
- [ ] No data leakage between users
- [ ] Database constraints enforced

### User Experience ✓

- [ ] Navigation is intuitive
- [ ] Forms are easy to use
- [ ] Filtering and sorting work smoothly
- [ ] Visual feedback for all actions
- [ ] Fast page transitions (Inertia SPA)
- [ ] No full page reloads
- [ ] Proper focus management

### Performance ✓

- [ ] Pages load quickly (< 2 seconds)
- [ ] Queries are optimized
- [ ] Pagination implemented
- [ ] Inertia partial reloads used where beneficial
- [ ] Images/assets optimized

---

## IMPLEMENTATION ORDER

### Phase 1: Backend Foundation (Day 1-2)

1. [ ] Install Laravel Breeze with Inertia + Vue
2. [ ] Create migrations (projects, tasks)
3. [ ] Create models with relationships
4. [ ] Set up policies
5. [ ] Create form requests
6. [ ] Test in Tinker

### Phase 2: Backend Controllers & Routes (Day 2-3)

1. [ ] Create ProjectController
2. [ ] Create TaskController
3. [ ] Create DashboardController
4. [ ] Define routes in web.php
5. [ ] Test with dd() or API testing tools

### Phase 3: Frontend Setup (Day 3-4)

1. [ ] Create base layout components
2. [ ] Create UI components (StatusBadge, DatePicker, etc.)
3. [ ] Create composables
4. [ ] Set up shared Inertia data
5. [ ] Test component rendering

### Phase 4: Projects Feature (Day 4-5)

1. [ ] Projects Index page
2. [ ] Project Create form
3. [ ] Project Edit form
4. [ ] Project Show page
5. [ ] Delete confirmation
6. [ ] Filtering and sorting

### Phase 5: Tasks Feature (Day 5-6)

1. [ ] Tasks Index page
2. [ ] Task Create form
3. [ ] Task Edit form
4. [ ] Project linking dropdown
5. [ ] Delete confirmation
6. [ ] Filtering and sorting

### Phase 6: Dashboard (Day 6-7)

1. [ ] Statistics cards
2. [ ] Upcoming items
3. [ ] Overdue warnings
4. [ ] Quick actions
5. [ ] Polish UI

### Phase 7: Testing & Polish (Day 7-8)

1. [ ] Test all CRUD operations
2. [ ] Test authorization (try accessing others' data)
3. [ ] Test validation
4. [ ] Test on mobile devices
5. [ ] Fix bugs and refine UI
6. [ ] Add loading states everywhere
7. [ ] Add empty states
8. [ ] Final responsive adjustments

---

## INERTIA-SPECIFIC BEST PRACTICES

### 1. Always Use Named Routes

```javascript
// Good
route('projects.show', project.id)
// Avoid
`/projects/${project.id}`;
```

### 2. Use Inertia Links for Navigation

```vue
<!-- Good -->
<Link :href="route('projects.index')">Projects</Link>

<!-- Avoid (causes full page reload) -->
<a href="/projects">Projects</a>
```

### 3. Preserve State on Form Submissions

```javascript
form.post(route('projects.store'), {
    preserveState: true,
    onSuccess: () => form.reset(),
});
```

### 4. Use Only on Partial Reloads

```javascript
router.reload({
    only: ['projects'], // Only reload projects prop
    preserveScroll: true,
});
```

### 5. Handle Flash Messages

```vue
<script setup>
import { usePage } from '@inertiajs/vue3';
import { computed, watch } from 'vue';

const page = usePage();
const flashSuccess = computed(() => page.props.flash?.success);

watch(flashSuccess, (message) => {
    if (message) {
        // Show toast notification
    }
});
</script>
```

### 6. Lazy Load Props for Performance

```php
// In controller
return Inertia::render('Projects/Index', [
    'projects' => $projects,
    'stats' => Inertia::lazy(fn () => $this->getStats()), // Only loaded when requested
]);
```

**Checklist:**

- [ ] Use named routes everywhere
- [ ] Use Inertia Links for navigation
- [ ] Preserve scroll where appropriate
- [ ] Handle flash messages globally
- [ ] Use lazy props for heavy data

---

## TESTING CHECKLIST

### Manual Testing

#### Authentication & Authorization

- [ ] Unauthenticated users redirected to login
- [ ] User A cannot view User B's projects
- [ ] User A cannot edit User B's tasks
- [ ] Policies prevent unauthorized access

#### Projects CRUD

- [ ] Create project with valid data
- [ ] Create project with invalid data (see errors)
- [ ] Edit project
- [ ] Delete project (tasks become standalone)
- [ ] View project with tasks

#### Tasks CRUD

- [ ] Create task without project
- [ ] Create task with project
- [ ] Edit task and change project
- [ ] Delete task
- [ ] Change task status

#### Filtering & Sorting

- [ ] Filter projects by status
- [ ] Filter tasks by project
- [ ] Filter tasks by status
- [ ] Sort by due date
- [ ] Sort by created date
- [ ] Pagination works

#### Due Dates

- [ ] Set due date on project
- [ ] Set due date on task
- [ ] Overdue items show red indicator
- [ ] Upcoming items show in dashboard
- [ ] Past due dates allowed for existing items

#### UI/UX

- [ ] Forms show loading state
- [ ] Success messages appear
- [ ] Error messages appear
- [ ] Confirmation dialogs work
- [ ] Empty states show when no data
- [ ] Responsive on mobile
- [ ] Responsive on tablet

### Edge Cases

- [ ] Create task with very long title (255 chars)
- [ ] Create project without description
- [ ] Delete project with 50+ tasks
- [ ] Edit task to remove project (set to null)
- [ ] Rapid clicking submit button
- [ ] Browser back button works correctly
- [ ] Form data persists on validation error
- [ ] XSS protection (try <script> in inputs)

### Performance

- [ ] Page loads < 2 seconds
- [ ] No N+1 queries (check Laravel Debugbar)
- [ ] Pagination limits queries
- [ ] Inertia partial reloads work
- [ ] No console errors

---

## NOTES & DECISIONS

### Design Decisions

- Using Inertia.js means no separate API endpoints needed
- All routing handled server-side by Laravel
- Vue components receive data as props from controllers
- Forms use Inertia's useForm for automatic CSRF, errors, loading states

### Technical Choices

- **Why Inertia?** Combines Laravel's server-side routing with SPA UX
- **Why Composition API?** Modern Vue 3 standard, better TypeScript support
- **Why Policies?** Clean authorization logic separate from controllers
- **Why Form Requests?** Reusable validation rules, keeps controllers clean

### Challenges & Solutions

- **Challenge:** Sharing data across all pages (like status options)
    - **Solution:** Use HandleInertiaRequests middleware's share() method

- **Challenge:** Real-time updates without API polling
    - **Solution:** Use Inertia's router.reload() with `only` parameter

- **Challenge:** Complex filtering with URL query params
    - **Solution:** Use composable to manage filters and sync with URL

### Future Enhancements

- [ ] Task priority levels (low, medium, high, critical)
- [ ] Task dependencies (Task B requires Task A)
- [ ] Recurring tasks (daily, weekly, monthly)
- [ ] Task comments and activity log
- [ ] File attachments to tasks/projects
- [ ] Team collaboration (share projects)
- [ ] Calendar view with drag-drop
- [ ] Email notifications for due dates
- [ ] Export to CSV/PDF
- [ ] Dark mode
- [ ] Keyboard shortcuts
- [ ] Search functionality
- [ ] Tags/labels for tasks
- [ ] Time tracking
- [ ] Kanban board view

---

## USEFUL COMMANDS

### Development

```bash
# Run migrations
php artisan migrate

# Run migrations fresh (WARNING: deletes data)
php artisan migrate:fresh

# Create new controller
php artisan make:controller ProjectController

# Create new model with migration
php artisan make:model Project -m

# Create policy
php artisan make:policy ProjectPolicy --model=Project

# Create form request
php artisan make:request StoreProjectRequest

# Clear cache
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

# Run tinker (test models)
php artisan tinker

# Run dev server
php artisan serve
npm run dev
```

### Database

```bash
# Seed database
php artisan db:seed

# Create seeder
php artisan make:seeder ProjectSeeder

# Rollback last migration
php artisan migrate:rollback

# Check migration status
php artisan migrate:status
```

### Debugging

```bash
# Install Laravel Debugbar (optional)
composer require barryvdh/laravel-debugbar --dev

# Dump routes
php artisan route:list

# Check policies
php artisan policy:list
```

---

## DEPENDENCIES

### Backend (composer.json)

```json
{
    "require": {
        "php": "^8.1",
        "laravel/framework": "^11.0",
        "laravel/sanctum": "^4.0",
        "laravel/tinker": "^2.8",
        "inertiajs/inertia-laravel": "^1.0"
    },
    "require-dev": {
        "laravel/breeze": "^2.0",
        "barryvdh/laravel-debugbar": "^3.9"
    }
}
```

### Frontend (package.json)

```json
{
    "devDependencies": {
        "@inertiajs/vue3": "^1.0.0",
        "@tailwindcss/forms": "^0.5.3",
        "@vitejs/plugin-vue": "^5.0.0",
        "autoprefixer": "^10.4.12",
        "laravel-vite-plugin": "^1.0.0",
        "postcss": "^8.4.31",
        "tailwindcss": "^3.2.1",
        "vite": "^5.0.0",
        "vue": "^3.4.0"
    },
    "dependencies": {
        "date-fns": "^3.0.0"
    }
}
```

**Optional UI Libraries:**

- `@headlessui/vue` - Accessible UI components
- `@heroicons/vue` - Icon set
- `v-calendar` - Date picker component
- `vue-toastification` - Toast notifications

---

## RESOURCES

### Official Documentation

- Laravel: https://laravel.com/docs
- Inertia.js: https://inertiajs.com
- Vue 3: https://vuejs.org
- Tailwind CSS: https://tailwindcss.com

### Helpful Links

- Laravel Breeze: https://laravel.com/docs/starter-kits#breeze
- Inertia + Laravel: https://inertiajs.com/server-side-setup
- Inertia + Vue: https://inertiajs.com/client-side-setup
- Vue Composition API: https://vuejs.org/guide/extras/composition-api-faq.html

### Community Resources

- Laracasts: https://laracasts.com
- Laravel News: https://laravel-news.com
- Inertia Examples: https://github.com/inertiajs

---

**Last Updated:** [Date]  
**Version:** 2.0 - Laravel + Vue + Inertia Stack  
**Status:** Ready for Implementation
