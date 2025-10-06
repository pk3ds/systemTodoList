<script setup lang="ts">
import EmptyState from '@/components/ui/EmptyState.vue';
import FilterBar from '@/components/ui/FilterBar.vue';
import ProjectCard from '@/components/Projects/ProjectCard.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { create } from '@/routes/projects';
import { Head, Link } from '@inertiajs/vue3';

interface Project {
    id: number;
    title: string;
    description?: string;
    status: 'planned' | 'on_hold' | 'ongoing' | 'done';
    due_date?: string;
    created_at: string;
    updated_at: string;
    tasks_count: number;
    is_overdue: boolean;
}

interface Filters {
    status?: string;
    sort?: string;
    order?: string;
}

defineProps<{
    projects: {
        data: Project[];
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
    filters: Filters;
}>();

const statusOptions = [
    { value: 'all', label: 'All Status' },
    { value: 'planned', label: 'Planned' },
    { value: 'on_hold', label: 'On Hold' },
    { value: 'ongoing', label: 'Ongoing' },
    { value: 'done', label: 'Done' },
];
</script>

<template>
    <Head title="Projects" />

    <AppLayout>
        <div class="py-8 sm:py-12">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <!-- Header -->
                <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900 dark:text-white">
                            Projects
                        </h1>
                        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                            Manage and organize your projects
                        </p>
                    </div>
                    <Link
                        :href="create().url"
                        class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-medium text-white shadow-sm transition-colors hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none dark:bg-blue-500 dark:hover:bg-blue-600"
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
                        New Project
                    </Link>
                </div>

                <!-- Filter Bar -->
                <FilterBar
                    :status-options="statusOptions"
                    :project-options="[]"
                    :current-filters="filters"
                    class="mb-6"
                />

                <!-- Projects List -->
                <div v-if="projects.data.length > 0" class="space-y-2">
                    <ProjectCard
                        v-for="project in projects.data"
                        :key="project.id"
                        :project="project"
                    />
                </div>

                <!-- Empty State -->
                <EmptyState
                    v-else
                    title="No projects found"
                    description="Get started by creating your first project to organize your tasks."
                    :action="{
                        label: 'Create Project',
                        onClick: () => create().url,
                    }"
                />

                <!-- Pagination -->
                <div
                    v-if="projects.data.length > 0"
                    class="mt-8 flex items-center justify-between border-t border-gray-200 pt-6 dark:border-gray-700"
                >
                    <div class="flex flex-1 justify-between sm:hidden">
                        <Link
                            v-if="projects.meta.current_page > 1"
                            :href="
                                projects.links[projects.meta.current_page - 2]
                                    ?.url || ''
                            "
                            class="relative inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700"
                        >
                            Previous
                        </Link>
                        <Link
                            v-if="
                                projects.meta.current_page <
                                projects.meta.last_page
                            "
                            :href="
                                projects.links[projects.meta.current_page]
                                    ?.url || ''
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
                                    projects.meta.from
                                }}</span>
                                to
                                <span class="font-medium">{{
                                    projects.meta.to
                                }}</span>
                                of
                                <span class="font-medium">{{
                                    projects.meta.total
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
                                    v-for="(link, index) in projects.links"
                                    :key="index"
                                    :href="link.url || ''"
                                    :class="[
                                        link.url === null
                                            ? 'relative inline-flex items-center rounded-md border border-gray-300 bg-white px-2 py-2 text-gray-400 hover:bg-gray-50 focus:z-20 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-500 dark:hover:bg-gray-700'
                                            : 'relative inline-flex items-center rounded-md border border-gray-300 bg-white px-2 py-2 text-sm font-medium text-gray-500 hover:bg-gray-50 focus:z-20 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700',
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
