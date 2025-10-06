<script setup lang="ts">
import EmptyState from '@/components/ui/EmptyState.vue';
import FilterBar from '@/components/ui/FilterBar.vue';
import TaskCard from '@/components/Tasks/TaskCard.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { create } from '@/routes/tasks';
import { Head, Link, router } from '@inertiajs/vue3';

interface Task {
    id: number;
    title: string;
    description?: string;
    status: 'planned' | 'on_hold' | 'ongoing' | 'done';
    due_date?: string;
    created_at: string;
    updated_at: string;
    project?: {
        id: number;
        title: string;
    } | null;
}

interface Project {
    id: number;
    title: string;
}

interface Filters {
    status?: string;
    project_id?: string | null;
    sort?: string;
    order?: string;
}

interface Props {
    tasks: {
        data: Task[];
        links: Array<{ url: string | null; label: string; active: boolean }>;
        meta: {
            current_page: number;
            from: number;
            last_page: number;
            path: string;
            per_page: number;
            to: number;
            total: number;
        };
    };
    projects: Project[];
    filters: Filters;
}

const props = defineProps<Props>();

const statusOptions = [
    { value: 'all', label: 'All Status' },
    { value: 'planned', label: 'Planned' },
    { value: 'on_hold', label: 'On Hold' },
    { value: 'ongoing', label: 'Ongoing' },
    { value: 'done', label: 'Done' },
];

const projectOptions = [
    { value: 'none', label: 'No Project' },
    ...props.projects.map((project) => ({
        value: project.id.toString(),
        label: project.title,
    })),
];
</script>

<template>
    <Head title="Tasks" />

    <AppLayout>
        <div class="py-8 sm:py-12">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <!-- Header -->
                <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900 dark:text-white">
                            Tasks
                        </h1>
                        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                            Manage and track all your tasks
                        </p>
                    </div>
                    <Link
                        :href="create().url"
                        class="inline-flex items-center justify-center gap-2 rounded-lg bg-green-600 px-5 py-2.5 text-sm font-medium text-white shadow-sm transition-colors hover:bg-green-700 focus:ring-2 focus:ring-green-500 focus:ring-offset-2 focus:outline-none dark:bg-green-700 dark:hover:bg-green-800"
                    >
                        <svg
                            class="h-5 w-5"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M12 4v16m8-8H4"
                            />
                        </svg>
                        New Task
                    </Link>
                </div>

                <!-- Filter Bar -->
                <FilterBar
                    :status-options="statusOptions"
                    :project-options="projectOptions"
                    :current-filters="filters"
                    class="mb-6"
                />

                <!-- Tasks List -->
                <div v-if="tasks.data.length > 0" class="space-y-2">
                    <TaskCard
                        v-for="task in tasks.data"
                        :key="task.id"
                        :task="task"
                    />
                </div>

                <!-- Empty State -->
                <EmptyState
                    v-else
                    title="No tasks found"
                    description="Get started by creating your first task."
                    :action="{
                        label: 'Create Task',
                        onClick: () => router.visit('/tasks/create'),
                    }"
                />

                <!-- Pagination -->
                <div
                    v-if="tasks.data.length > 0"
                    class="mt-8 flex items-center justify-between border-t border-gray-200 pt-6 dark:border-gray-700"
                >
                    <div class="flex flex-1 justify-between sm:hidden">
                        <Link
                            v-if="tasks.meta.current_page > 1"
                            :href="
                                tasks.links[tasks.meta.current_page - 2]?.url ||
                                ''
                            "
                            class="relative inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700"
                        >
                            Previous
                        </Link>
                        <Link
                            v-if="
                                tasks.meta.current_page < tasks.meta.last_page
                            "
                            :href="
                                tasks.links[tasks.meta.current_page]?.url || ''
                            "
                            class="relative ml-3 inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700"
                        >
                            Next
                        </Link>
                    </div>
                    <div
                        class="hidden sm:flex sm:flex-1 sm:items-center sm:justify-between"
                    >
                        <div>
                            <p class="text-sm text-gray-700 dark:text-gray-300">
                                Showing
                                <span class="font-medium">{{
                                    tasks.meta.from
                                }}</span>
                                to
                                <span class="font-medium">{{
                                    tasks.meta.to
                                }}</span>
                                of
                                <span class="font-medium">{{
                                    tasks.meta.total
                                }}</span>
                                results
                            </p>
                        </div>
                        <div>
                            <nav
                                class="isolate inline-flex -space-x-px rounded-md shadow-sm"
                                aria-label="Pagination"
                            >
                                <Link
                                    v-for="(link, index) in tasks.links"
                                    :key="index"
                                    :href="link.url || ''"
                                    :class="[
                                        link.url === null
                                            ? 'relative inline-flex items-center rounded-md border border-gray-300 bg-white px-2 py-2 text-gray-400 hover:bg-gray-50 focus:z-20 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-500 dark:hover:bg-gray-700'
                                            : 'relative inline-flex items-center rounded-md border border-gray-300 bg-white px-2 py-2 text-sm font-medium text-gray-500 hover:bg-gray-50 focus:z-20 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-400 dark:hover:bg-gray-700',
                                        link.active
                                            ? 'z-10 border-blue-500 bg-blue-50 text-blue-600 dark:border-blue-400 dark:bg-blue-900 dark:text-blue-300'
                                            : '',
                                    ]"
                                    :aria-current="
                                        link.active ? 'page' : undefined
                                    "
                                    v-html="link.label"
                                />
                            </nav>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
