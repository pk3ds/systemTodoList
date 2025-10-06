<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import StatusBadge from '@/components/ui/StatusBadge.vue';
import { useDateFormatting } from '@/composables/useDateFormatting';
import { edit, destroy } from '@/routes/tasks';
import { computed, ref } from 'vue';
import ConfirmDialog from '@/components/ui/ConfirmDialog.vue';
import { router } from '@inertiajs/vue3';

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

const props = defineProps<{
    task: Task;
}>();

const { formatDate, isOverdue } = useDateFormatting();

const showDeleteDialog = ref(false);

// Status icon based on task status
const statusIcon = computed(() => {
    const icons: Record<string, string> = {
        'planned': 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2',
        'on_hold': 'M10 9v6m4-6v6m7-3a9 9 0 11-18 0 9 9 0 0118 0z',
        'ongoing': 'M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z M21 12a9 9 0 11-18 0 9 9 0 0118 0z',
        'done': 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z'
    };
    return icons[props.task.status] || icons.planned;
});

const statusColor = computed(() => {
    const colors: Record<string, string> = {
        'planned': 'bg-blue-100 text-blue-600 dark:bg-blue-900/30 dark:text-blue-400',
        'on_hold': 'bg-yellow-100 text-yellow-600 dark:bg-yellow-900/30 dark:text-yellow-400',
        'ongoing': 'bg-green-100 text-green-600 dark:bg-green-900/30 dark:text-green-400',
        'done': 'bg-gray-100 text-gray-600 dark:bg-gray-700/30 dark:text-gray-400'
    };
    return colors[props.task.status] || colors.planned;
});

const deleteTask = () => {
    router.delete(destroy(props.task.id).url, {
        onSuccess: () => {
            showDeleteDialog.value = false;
        },
    });
};
</script>

<template>
    <div
        class="group flex items-center justify-between gap-4 rounded-lg border border-gray-200 bg-white px-6 py-4 transition-all hover:border-blue-400 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:hover:border-blue-600 dark:hover:bg-gray-750"
    >
        <!-- Left: Icon, Title & Metadata -->
        <div class="flex min-w-0 flex-1 items-center gap-4">
            <!-- Status Icon -->
            <div
                class="flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-lg"
                :class="statusColor"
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
                        :d="statusIcon"
                    />
                </svg>
            </div>

            <!-- Task Info -->
            <div class="min-w-0 flex-1">
                <Link
                    :href="edit(task.id).url"
                    class="block truncate text-base font-semibold text-gray-900 transition-colors hover:text-blue-600 dark:text-white dark:hover:text-blue-400"
                >
                    {{ task.title }}
                </Link>
                <div class="mt-1 flex flex-wrap items-center gap-3 text-sm text-gray-500 dark:text-gray-400">
                    <!-- Project -->
                    <span v-if="task.project" class="flex items-center gap-1">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"
                            />
                        </svg>
                        {{ task.project.title }}
                    </span>
                    <span v-else class="flex items-center gap-1 text-gray-400 dark:text-gray-500">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"
                            />
                        </svg>
                        No Project
                    </span>

                    <!-- Due Date -->
                    <span
                        v-if="task.due_date"
                        class="flex items-center gap-1"
                        :class="{
                            'text-red-600 dark:text-red-400': isOverdue(task.due_date, task.status),
                        }"
                    >
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"
                            />
                        </svg>
                        {{ formatDate(task.due_date) }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Right: Status & Actions -->
        <div class="flex items-center gap-4">
            <!-- Status Badge -->
            <StatusBadge :status="task.status" />

            <!-- Action Buttons (visible on hover) -->
            <div class="flex items-center gap-2 opacity-0 transition-opacity group-hover:opacity-100">
                <Link
                    :href="edit(task.id).url"
                    class="flex h-8 w-8 items-center justify-center rounded-lg text-gray-400 transition-colors hover:bg-gray-100 hover:text-gray-600 dark:hover:bg-gray-700 dark:hover:text-gray-300"
                >
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"
                        />
                    </svg>
                </Link>

                <button
                    @click="showDeleteDialog = true"
                    class="flex h-8 w-8 items-center justify-center rounded-lg text-gray-400 transition-colors hover:bg-red-50 hover:text-red-600 dark:hover:bg-red-900/30 dark:hover:text-red-400"
                >
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"
                        />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Dialog -->
    <ConfirmDialog
        v-model="showDeleteDialog"
        title="Delete Task"
        description="Are you sure you want to delete this task? This action cannot be undone."
        confirm-text="Delete Task"
        variant="destructive"
        @confirm="deleteTask"
        @cancel="showDeleteDialog = false"
    />
</template>
