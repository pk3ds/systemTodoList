<script setup lang="ts">
import ProgressBar from '@/components/ui/ProgressBar.vue';
import QuickTaskCreate from '@/components/ui/QuickTaskCreate.vue';
import StatusBadge from '@/components/ui/StatusBadge.vue';
import { useDateFormatting } from '@/composables/useDateFormatting';
import { useStatusColors } from '@/composables/useStatusColors';
import AppLayout from '@/layouts/AppLayout.vue';
import { dashboard } from '@/routes';
import { create as createProject, show as showProject } from '@/routes/projects';
import { create as createTask } from '@/routes/tasks';
import { type BreadcrumbItem } from '@/types';
import { Head, Link, router } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

type StatusType = 'planned' | 'on_hold' | 'ongoing' | 'done';

interface Task {
    id: number;
    title: string;
    due_date: string;
    status: StatusType;
    project?: {
        id: number;
        title: string;
    };
}

const props = defineProps<{
    stats: {
        projects: {
            total: number;
            planned: number;
            on_hold: number;
            ongoing: number;
            done: number;
        };
        tasks: {
            total: number;
            planned: number;
            on_hold: number;
            ongoing: number;
            done: number;
        };
    };
    todaysTasks: Task[];
    upcoming: {
        projects: Array<{
            id: number;
            title: string;
            due_date: string;
            status: StatusType;
        }>;
        tasks: Task[];
    };
    overdue: {
        projects: number;
        tasks: number;
    };
    recentTasks: Task[];
    tasksByStatus: {
        planned: Task[];
        ongoing: Task[];
        on_hold: Task[];
    };
}>();

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: dashboard().url,
    },
];

const { formatDate } = useDateFormatting();
const { getStatusConfig } = useStatusColors();

// Completion percentage
const tasksCompletionPercentage = computed(() => {
    const total = props.stats.tasks.total;
    const done = props.stats.tasks.done;
    return total > 0 ? Math.round((done / total) * 100) : 0;
});

const projectsCompletionPercentage = computed(() => {
    const total = props.stats.projects.total;
    const done = props.stats.projects.done;
    return total > 0 ? Math.round((done / total) * 100) : 0;
});

// Toggle task status
const toggleTaskStatus = (taskId: number, currentStatus: StatusType) => {
    const newStatus = currentStatus === 'done' ? 'ongoing' : 'done';
    router.put(
        `/tasks/${taskId}`,
        { status: newStatus },
        { preserveScroll: true }
    );
};

// Task filter
type TaskFilter = 'due_today' | 'not_done';
const activeTaskFilter = ref<TaskFilter>('due_today');

const filteredTasks = computed(() => {
    if (activeTaskFilter.value === 'due_today') {
        return props.todaysTasks;
    } else {
        // Not done - show all incomplete tasks
        return [
            ...props.todaysTasks,
            ...props.tasksByStatus.planned,
            ...props.tasksByStatus.ongoing,
            ...props.tasksByStatus.on_hold,
        ].filter((task, index, self) =>
            // Remove duplicates by id
            index === self.findIndex((t) => t.id === task.id)
        );
    }
});

const filterOptions = [
    { value: 'due_today' as TaskFilter, label: 'Due Today' },
    { value: 'not_done' as TaskFilter, label: 'Not Done' },
];
</script>

<template>
    <Head title="Dashboard" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="py-8">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <!-- Header -->
                <div class="mb-8 flex items-center justify-between">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900 dark:text-white">
                            Good {{ new Date().getHours() < 12 ? 'morning' : new Date().getHours() < 18 ? 'afternoon' : 'evening' }}
                        </h1>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                            {{ new Date().toLocaleDateString('en-US', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' }) }}
                        </p>
                    </div>
                    <div class="flex gap-2">
                        <Link
                            :href="createTask().url"
                            class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600"
                        >
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                            New Task
                        </Link>
                        <Link
                            :href="createProject().url"
                            class="inline-flex items-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700"
                        >
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
                            </svg>
                            New Project
                        </Link>
                    </div>
                </div>

                <!-- Progress Overview -->
                <div class="mb-8 grid grid-cols-1 gap-6 md:grid-cols-2">
                    <!-- Tasks Progress -->
                    <div class="rounded-lg bg-white p-6 shadow-sm dark:bg-gray-800">
                        <div class="mb-4 flex items-center justify-between">
                            <h3 class="text-sm font-medium text-gray-700 dark:text-gray-300">Tasks Progress</h3>
                            <span class="text-2xl font-bold text-gray-900 dark:text-white">
                                {{ props.stats.tasks.total }}
                            </span>
                        </div>
                        <ProgressBar
                            :current="props.stats.tasks.done"
                            :total="props.stats.tasks.total"
                            color="green"
                        />
                        <div class="mt-3 flex gap-4 text-xs">
                            <span class="text-yellow-600 dark:text-yellow-500">{{ props.stats.tasks.planned }} planned</span>
                            <span class="text-blue-600 dark:text-blue-500">{{ props.stats.tasks.ongoing }} ongoing</span>
                            <span class="text-gray-600 dark:text-gray-400">{{ props.stats.tasks.on_hold }} on hold</span>
                        </div>
                    </div>

                    <!-- Projects Progress -->
                    <div class="rounded-lg bg-white p-6 shadow-sm dark:bg-gray-800">
                        <div class="mb-4 flex items-center justify-between">
                            <h3 class="text-sm font-medium text-gray-700 dark:text-gray-300">Projects Progress</h3>
                            <span class="text-2xl font-bold text-gray-900 dark:text-white">
                                {{ props.stats.projects.total }}
                            </span>
                        </div>
                        <ProgressBar
                            :current="props.stats.projects.done"
                            :total="props.stats.projects.total"
                            color="blue"
                        />
                        <div class="mt-3 flex gap-4 text-xs">
                            <span class="text-yellow-600 dark:text-yellow-500">{{ props.stats.projects.planned }} planned</span>
                            <span class="text-blue-600 dark:text-blue-500">{{ props.stats.projects.ongoing }} ongoing</span>
                            <span class="text-gray-600 dark:text-gray-400">{{ props.stats.projects.on_hold }} on hold</span>
                        </div>
                    </div>
                </div>

                <!-- Main Content -->
                <div class="grid grid-cols-1 gap-8 lg:grid-cols-3">
                    <!-- Left Column: Today & Upcoming -->
                    <div class="lg:col-span-2 space-y-8">
                        <!-- Today's Tasks -->
                        <div>
                            <div class="mb-4 flex items-center justify-between">
                                <h2 class="text-lg font-semibold text-gray-900 dark:text-white">
                                    My Tasks
                                </h2>
                                <span class="text-sm text-gray-500 dark:text-gray-400">
                                    {{ filteredTasks.length }} task{{ filteredTasks.length !== 1 ? 's' : '' }}
                                </span>
                            </div>

                            <!-- Filter Buttons -->
                            <div class="mb-4 flex gap-2">
                                <button
                                    v-for="filter in filterOptions"
                                    :key="filter.value"
                                    @click="activeTaskFilter = filter.value"
                                    :class="[
                                        'rounded-lg px-4 py-2 text-sm font-medium transition-all',
                                        activeTaskFilter === filter.value
                                            ? 'bg-blue-600 text-white shadow-sm dark:bg-blue-500'
                                            : 'bg-gray-100 text-gray-700 hover:bg-gray-200 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700'
                                    ]"
                                >
                                    {{ filter.label }}
                                </button>
                            </div>

                            <div class="space-y-2">
                                <div
                                    v-for="task in filteredTasks"
                                    :key="task.id"
                                    class="group flex items-start gap-3 rounded-lg bg-white p-4 shadow-sm transition-all hover:shadow-md dark:bg-gray-800"
                                >
                                    <button
                                        @click="toggleTaskStatus(task.id, task.status)"
                                        class="mt-0.5 flex-shrink-0"
                                    >
                                        <div
                                            :class="[
                                                'flex h-5 w-5 items-center justify-center rounded border-2 transition-all',
                                                task.status === 'done'
                                                    ? 'border-green-500 bg-green-500'
                                                    : 'border-gray-300 hover:border-blue-500 dark:border-gray-600'
                                            ]"
                                        >
                                            <svg
                                                v-if="task.status === 'done'"
                                                class="h-3 w-3 text-white"
                                                fill="none"
                                                stroke="currentColor"
                                                viewBox="0 0 24 24"
                                            >
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                                            </svg>
                                        </div>
                                    </button>
                                    <div class="flex-1 min-w-0">
                                        <p
                                            :class="[
                                                'text-sm font-medium',
                                                task.status === 'done'
                                                    ? 'text-gray-400 line-through dark:text-gray-500'
                                                    : 'text-gray-900 dark:text-white'
                                            ]"
                                        >
                                            {{ task.title }}
                                        </p>
                                        <div class="mt-1 flex items-center gap-2 text-xs text-gray-500 dark:text-gray-400">
                                            <StatusBadge :status="task.status" />
                                            <span v-if="task.project" class="flex items-center gap-1">
                                                <svg class="h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
                                                </svg>
                                                {{ task.project.title }}
                                            </span>
                                            <span v-if="task.due_date">{{ formatDate(task.due_date) }}</span>
                                        </div>
                                    </div>
                                </div>

                                <QuickTaskCreate @created="router.reload()" />

                                <div
                                    v-if="filteredTasks.length === 0"
                                    class="rounded-lg border-2 border-dashed border-gray-200 bg-gray-50 p-8 text-center dark:border-gray-700 dark:bg-gray-800/50"
                                >
                                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <p class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                                        {{ activeTaskFilter === 'due_today' ? 'No tasks due today' : 'No incomplete tasks' }}
                                    </p>
                                    <p class="text-xs text-gray-400 dark:text-gray-500">You're all caught up!</p>
                                </div>
                            </div>
                        </div>

                        <!-- Board View -->
                        <div>
                            <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">
                                My Tasks
                            </h2>

                            <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                                <!-- Planned Column -->
                                <div class="rounded-lg bg-yellow-50 p-4 dark:bg-yellow-900/10">
                                    <div class="mb-3 flex items-center justify-between">
                                        <h3 class="text-sm font-semibold text-yellow-900 dark:text-yellow-400">Planned</h3>
                                        <span class="rounded-full bg-yellow-200 px-2 py-0.5 text-xs font-medium text-yellow-900 dark:bg-yellow-900/50 dark:text-yellow-400">
                                            {{ props.tasksByStatus.planned.length }}
                                        </span>
                                    </div>
                                    <div class="space-y-2">
                                        <div
                                            v-for="task in props.tasksByStatus.planned"
                                            :key="task.id"
                                            class="rounded bg-white p-3 text-sm shadow-sm dark:bg-gray-800"
                                        >
                                            <p class="font-medium text-gray-900 dark:text-white">{{ task.title }}</p>
                                            <p v-if="task.due_date" class="mt-1 text-xs text-gray-500">{{ formatDate(task.due_date) }}</p>
                                        </div>
                                        <p v-if="props.tasksByStatus.planned.length === 0" class="text-xs text-gray-500 dark:text-gray-400">No planned tasks</p>
                                    </div>
                                </div>

                                <!-- Ongoing Column -->
                                <div class="rounded-lg bg-blue-50 p-4 dark:bg-blue-900/10">
                                    <div class="mb-3 flex items-center justify-between">
                                        <h3 class="text-sm font-semibold text-blue-900 dark:text-blue-400">Ongoing</h3>
                                        <span class="rounded-full bg-blue-200 px-2 py-0.5 text-xs font-medium text-blue-900 dark:bg-blue-900/50 dark:text-blue-400">
                                            {{ props.tasksByStatus.ongoing.length }}
                                        </span>
                                    </div>
                                    <div class="space-y-2">
                                        <div
                                            v-for="task in props.tasksByStatus.ongoing"
                                            :key="task.id"
                                            class="rounded bg-white p-3 text-sm shadow-sm dark:bg-gray-800"
                                        >
                                            <p class="font-medium text-gray-900 dark:text-white">{{ task.title }}</p>
                                            <p v-if="task.due_date" class="mt-1 text-xs text-gray-500">{{ formatDate(task.due_date) }}</p>
                                        </div>
                                        <p v-if="props.tasksByStatus.ongoing.length === 0" class="text-xs text-gray-500 dark:text-gray-400">No ongoing tasks</p>
                                    </div>
                                </div>

                                <!-- On Hold Column -->
                                <div class="rounded-lg bg-gray-50 p-4 dark:bg-gray-800/50">
                                    <div class="mb-3 flex items-center justify-between">
                                        <h3 class="text-sm font-semibold text-gray-900 dark:text-gray-400">On Hold</h3>
                                        <span class="rounded-full bg-gray-200 px-2 py-0.5 text-xs font-medium text-gray-900 dark:bg-gray-700 dark:text-gray-400">
                                            {{ props.tasksByStatus.on_hold.length }}
                                        </span>
                                    </div>
                                    <div class="space-y-2">
                                        <div
                                            v-for="task in props.tasksByStatus.on_hold"
                                            :key="task.id"
                                            class="rounded bg-white p-3 text-sm shadow-sm dark:bg-gray-800"
                                        >
                                            <p class="font-medium text-gray-900 dark:text-white">{{ task.title }}</p>
                                            <p v-if="task.due_date" class="mt-1 text-xs text-gray-500">{{ formatDate(task.due_date) }}</p>
                                        </div>
                                        <p v-if="props.tasksByStatus.on_hold.length === 0" class="text-xs text-gray-500 dark:text-gray-400">No tasks on hold</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column: Sidebar -->
                    <div class="space-y-6">
                        <!-- Overdue Alert -->
                        <div
                            v-if="props.overdue.projects + props.overdue.tasks > 0"
                            class="rounded-lg border border-red-200 bg-red-50 p-4 dark:border-red-800 dark:bg-red-900/20"
                        >
                            <div class="flex items-start gap-3">
                                <svg class="h-5 w-5 flex-shrink-0 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <div>
                                    <h3 class="text-sm font-semibold text-red-900 dark:text-red-400">Overdue Items</h3>
                                    <p class="mt-1 text-xs text-red-700 dark:text-red-300">
                                        {{ props.overdue.tasks }} task{{ props.overdue.tasks !== 1 ? 's' : '' }},
                                        {{ props.overdue.projects }} project{{ props.overdue.projects !== 1 ? 's' : '' }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Upcoming -->
                        <div class="rounded-lg bg-white p-4 shadow-sm dark:bg-gray-800">
                            <h3 class="mb-3 text-sm font-semibold text-gray-900 dark:text-white">Upcoming</h3>
                            <div class="space-y-3">
                                <div v-for="task in props.upcoming.tasks.slice(0, 5)" :key="task.id" class="text-sm">
                                    <p class="font-medium text-gray-900 dark:text-white">{{ task.title }}</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">{{ formatDate(task.due_date) }}</p>
                                </div>
                                <p v-if="props.upcoming.tasks.length === 0" class="text-xs text-gray-500 dark:text-gray-400">
                                    No upcoming tasks
                                </p>
                            </div>
                        </div>

                        <!-- Recent Activity -->
                        <div class="rounded-lg bg-white p-4 shadow-sm dark:bg-gray-800">
                            <h3 class="mb-3 text-sm font-semibold text-gray-900 dark:text-white">Recent Activity</h3>
                            <div class="space-y-3">
                                <div v-for="task in props.recentTasks.slice(0, 5)" :key="task.id" class="flex items-start gap-2 text-sm">
                                    <StatusBadge :status="task.status" />
                                    <div class="flex-1 min-w-0">
                                        <p class="truncate font-medium text-gray-900 dark:text-white">{{ task.title }}</p>
                                        <p v-if="task.project" class="text-xs text-gray-500 dark:text-gray-400">{{ task.project.title }}</p>
                                    </div>
                                </div>
                                <p v-if="props.recentTasks.length === 0" class="text-xs text-gray-500 dark:text-gray-400">
                                    No recent activity
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
