<script setup lang="ts">
import Breadcrumbs from '@/components/Breadcrumbs.vue';
import ConfirmDialog from '@/components/ui/ConfirmDialog.vue';
import EmptyState from '@/components/ui/EmptyState.vue';
import StatusBadge from '@/components/ui/StatusBadge.vue';
import { useDateFormatting } from '@/composables/useDateFormatting';
import AppLayout from '@/layouts/AppLayout.vue';
import { destroy, edit, index } from '@/routes/projects';
import { create as createTask, edit as editTask } from '@/routes/tasks';
import { Head, Link, router } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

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
    tasks: Array<{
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
        };
    }>;
}

const props = defineProps<{
    project: Project;
}>();

const { formatDate } = useDateFormatting();

const breadcrumbs = computed(() => [
    { label: 'Projects', href: index().url },
    { label: props.project.title, href: '', current: true },
]);

const showDeleteDialog = ref(false);

const confirmDelete = () => {
    router.delete(destroy(props.project.id).url, {
        onSuccess: () => {
            // Success message will be shown by Inertia flash
        },
    });
};

const openDeleteDialog = () => {
    showDeleteDialog.value = true;
};

const closeDeleteDialog = () => {
    showDeleteDialog.value = false;
};
</script>

<template>
    <Head :title="project.title" />

    <AppLayout>
        <div class="py-8 sm:py-12">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <!-- Breadcrumbs -->
                <Breadcrumbs :breadcrumbs="breadcrumbs" class="mb-6" />

                <!-- Project Header Card -->
                <div class="mb-8 overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
                    <!-- Header Section -->
                    <div class="border-b border-gray-200 bg-gradient-to-r from-blue-50 to-indigo-50 px-6 py-6 dark:border-gray-700 dark:from-gray-800 dark:to-gray-700 sm:px-8">
                        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                            <div class="flex-1">
                                <h1 class="text-2xl font-bold text-gray-900 dark:text-white sm:text-3xl">
                                    {{ project.title }}
                                </h1>
                                <div class="mt-3 flex flex-wrap items-center gap-3">
                                    <StatusBadge :status="project.status" />
                                    <span class="flex items-center gap-1 text-sm text-gray-600 dark:text-gray-400">
                                        <svg
                                            class="h-4 w-4"
                                            fill="none"
                                            stroke="currentColor"
                                            viewBox="0 0 24 24"
                                        >
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"
                                            />
                                        </svg>
                                        Created {{ formatDate(project.created_at) }}
                                    </span>
                                </div>
                            </div>
                            <div class="flex gap-2">
                                <Link
                                    :href="edit(project.id).url"
                                    class="inline-flex items-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm transition-colors hover:bg-gray-50 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 dark:hover:bg-gray-600"
                                >
                                    <svg
                                        class="h-4 w-4"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"
                                        />
                                    </svg>
                                    Edit
                                </Link>
                                <button
                                    @click="openDeleteDialog"
                                    class="inline-flex items-center gap-2 rounded-lg bg-red-600 px-4 py-2 text-sm font-medium text-white shadow-sm transition-colors hover:bg-red-700 focus:ring-2 focus:ring-red-500 focus:ring-offset-2 focus:outline-none dark:bg-red-700 dark:hover:bg-red-800"
                                >
                                    <svg
                                        class="h-4 w-4"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
                                        />
                                    </svg>
                                    Delete
                                </button>
                            </div>
                        </div>

                        <!-- Project Description -->
                        <div v-if="project.description" class="mt-4">
                            <p class="text-gray-700 dark:text-gray-300">{{ project.description }}</p>
                        </div>
                    </div>

                    <!-- Project Stats -->
                    <div class="grid grid-cols-1 gap-px bg-gray-200 dark:bg-gray-700 sm:grid-cols-3">
                        <div class="bg-white px-6 py-5 dark:bg-gray-800">
                            <div class="flex items-center gap-3">
                                <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-blue-100 dark:bg-blue-900">
                                    <svg
                                        class="h-6 w-6 text-blue-600 dark:text-blue-400"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"
                                        />
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">
                                        Total Tasks
                                    </p>
                                    <p class="text-2xl font-bold text-gray-900 dark:text-white">
                                        {{ project.tasks_count }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div
                            v-if="project.due_date"
                            class="bg-white px-6 py-5 dark:bg-gray-800"
                        >
                            <div class="flex items-center gap-3">
                                <div
                                    class="flex h-12 w-12 items-center justify-center rounded-lg"
                                    :class="
                                        project.is_overdue
                                            ? 'bg-red-100 dark:bg-red-900'
                                            : 'bg-green-100 dark:bg-green-900'
                                    "
                                >
                                    <svg
                                        class="h-6 w-6"
                                        :class="
                                            project.is_overdue
                                                ? 'text-red-600 dark:text-red-400'
                                                : 'text-green-600 dark:text-green-400'
                                        "
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"
                                        />
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">
                                        Due Date
                                    </p>
                                    <p
                                        class="text-2xl font-bold"
                                        :class="
                                            project.is_overdue
                                                ? 'text-red-600 dark:text-red-400'
                                                : 'text-gray-900 dark:text-white'
                                        "
                                    >
                                        {{ formatDate(project.due_date) }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="bg-white px-6 py-5 dark:bg-gray-800">
                            <div class="flex items-center gap-3">
                                <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-purple-100 dark:bg-purple-900">
                                    <svg
                                        class="h-6 w-6 text-purple-600 dark:text-purple-400"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"
                                        />
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-600 dark:text-gray-400">
                                        Last Updated
                                    </p>
                                    <p class="text-xl font-bold text-gray-900 dark:text-white">
                                        {{ formatDate(project.updated_at) }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tasks Section -->
                <div>
                    <div class="mb-6 flex items-center justify-between">
                        <div>
                            <h2 class="text-xl font-semibold text-gray-900 dark:text-white">
                                Project Tasks
                            </h2>
                            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                                Manage tasks associated with this project
                            </p>
                        </div>
                        <Link
                            :href="createTask().url"
                            :query="{ project_id: project.id }"
                            class="inline-flex items-center gap-2 rounded-lg bg-green-600 px-4 py-2 text-sm font-medium text-white shadow-sm transition-colors hover:bg-green-700 focus:ring-2 focus:ring-green-500 focus:ring-offset-2 focus:outline-none dark:bg-green-700 dark:hover:bg-green-800"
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
                            Add Task
                        </Link>
                    </div>

                    <!-- Tasks List -->
                    <div v-if="project.tasks.length > 0" class="space-y-3">
                        <div
                            v-for="task in project.tasks"
                            :key="task.id"
                            class="group overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm transition-all hover:border-blue-200 hover:shadow-md dark:border-gray-700 dark:bg-gray-800 dark:hover:border-blue-700"
                        >
                            <div class="flex items-start justify-between p-5">
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-center gap-3">
                                        <Link
                                            :href="editTask(task.id).url"
                                            class="text-lg font-medium text-gray-900 transition-colors hover:text-blue-600 dark:text-white dark:hover:text-blue-400"
                                        >
                                            {{ task.title }}
                                        </Link>
                                        <StatusBadge :status="task.status" />
                                    </div>
                                    <p
                                        v-if="task.description"
                                        class="mt-2 line-clamp-2 text-sm text-gray-600 dark:text-gray-300"
                                    >
                                        {{ task.description }}
                                    </p>
                                    <div class="mt-3 flex flex-wrap items-center gap-4">
                                        <span
                                            v-if="task.due_date"
                                            class="flex items-center gap-1.5 text-sm text-gray-600 dark:text-gray-400"
                                        >
                                            <svg
                                                class="h-4 w-4"
                                                fill="none"
                                                stroke="currentColor"
                                                viewBox="0 0 24 24"
                                            >
                                                <path
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    stroke-width="2"
                                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"
                                                />
                                            </svg>
                                            Due {{ formatDate(task.due_date) }}
                                        </span>
                                        <span class="flex items-center gap-1.5 text-sm text-gray-600 dark:text-gray-400">
                                            <svg
                                                class="h-4 w-4"
                                                fill="none"
                                                stroke="currentColor"
                                                viewBox="0 0 24 24"
                                            >
                                                <path
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    stroke-width="2"
                                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"
                                                />
                                            </svg>
                                            {{ formatDate(task.created_at) }}
                                        </span>
                                    </div>
                                </div>
                                <Link
                                    :href="editTask(task.id).url"
                                    class="ml-4 flex h-9 w-9 items-center justify-center rounded-lg text-gray-400 transition-colors hover:bg-gray-100 hover:text-gray-600 dark:hover:bg-gray-700 dark:hover:text-gray-300"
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
                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"
                                        />
                                    </svg>
                                </Link>
                            </div>
                        </div>
                    </div>

                    <!-- Empty State -->
                    <EmptyState
                        v-else
                        title="No tasks yet"
                        description="Get started by adding your first task to this project."
                        :action="{
                            label: 'Add Task',
                            onClick: () =>
                                createTask({
                                    query: { project_id: project.id },
                                }).url,
                        }"
                    />
                </div>
            </div>
        </div>

        <!-- Delete Confirmation Dialog -->
        <ConfirmDialog
            v-model="showDeleteDialog"
            title="Delete Project"
            description="Are you sure you want to delete this project? This action cannot be undone."
            confirm-text="Delete Project"
            variant="destructive"
            @confirm="confirmDelete"
            @cancel="closeDeleteDialog"
        />
    </AppLayout>
</template>
