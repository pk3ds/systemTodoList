<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import StatusBadge from '@/components/ui/StatusBadge.vue';
import { useDateFormatting } from '@/composables/useDateFormatting';
import { show, edit } from '@/routes/projects';
import { computed } from 'vue';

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
    tasks?: Array<{
        id: number;
        status: 'planned' | 'on_hold' | 'ongoing' | 'done';
    }>;
}

const props = defineProps<{
    project: Project;
}>();

const { formatDate } = useDateFormatting();

// Calculate completion percentage
const completionPercentage = computed(() => {
    if (!props.project.tasks_count) return 0;

    // If tasks array is available, count done tasks
    if (props.project.tasks && props.project.tasks.length > 0) {
        const doneTasks = props.project.tasks.filter(task => task.status === 'done').length;
        return Math.round((doneTasks / props.project.tasks.length) * 100);
    }

    // Otherwise, show project status as percentage
    const statusPercentages: Record<string, number> = {
        'planned': 0,
        'on_hold': 25,
        'ongoing': 60,
        'done': 100
    };

    return statusPercentages[props.project.status] || 0;
});

// Get status info
const activeTasksCount = computed(() => {
    if (props.project.tasks && props.project.tasks.length > 0) {
        return props.project.tasks.filter(task => task.status === 'ongoing').length;
    }
    return props.project.status === 'ongoing' ? 1 : 0;
});

// Progress bar color based on completion
const progressBarColor = computed(() => {
    if (completionPercentage.value === 100) return 'bg-green-500';
    if (completionPercentage.value >= 60) return 'bg-blue-500';
    if (completionPercentage.value >= 25) return 'bg-yellow-500';
    return 'bg-gray-400';
});
</script>

<template>
    <Link
        :href="show(project.id).url"
        class="group flex items-center justify-between gap-4 rounded-lg border border-gray-200 bg-white px-6 py-4 transition-all hover:border-blue-400 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:hover:border-blue-600 dark:hover:bg-gray-750"
    >
        <!-- Left: Icon & Title -->
        <div class="flex min-w-0 flex-1 items-center gap-3">
            <!-- Project Icon -->
            <div class="flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-lg bg-blue-100 dark:bg-blue-900/30">
                <svg
                    class="h-5 w-5 text-blue-600 dark:text-blue-400"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24"
                >
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"
                    />
                </svg>
            </div>

            <!-- Title & Description -->
            <div class="min-w-0 flex-1">
                <h3 class="truncate text-base font-semibold text-gray-900 dark:text-white">
                    {{ project.title }}
                </h3>
                <p v-if="project.description" class="truncate text-sm text-gray-500 dark:text-gray-400">
                    {{ project.description }}
                </p>
            </div>
        </div>

        <!-- Right: Stats & Progress -->
        <div class="flex items-center gap-6">
            <!-- Active Tasks Count -->
            <div class="flex items-center gap-2 text-sm">
                <span class="font-medium text-blue-600 dark:text-blue-400">
                    {{ activeTasksCount }} Active
                </span>
            </div>

            <!-- Progress Percentage & Bar -->
            <div class="flex items-center gap-3">
                <span class="min-w-[3rem] text-right text-sm font-semibold text-gray-700 dark:text-gray-300">
                    {{ completionPercentage }}%
                </span>

                <!-- Progress Bar -->
                <div class="h-2 w-24 overflow-hidden rounded-full bg-gray-200 dark:bg-gray-700">
                    <div
                        :class="progressBarColor"
                        class="h-full transition-all duration-300"
                        :style="{ width: `${completionPercentage}%` }"
                    ></div>
                </div>
            </div>

            <!-- Edit Button (appears on hover) -->
            <Link
                :href="edit(project.id).url"
                class="opacity-0 transition-opacity group-hover:opacity-100"
                @click.stop
            >
                <svg
                    class="h-5 w-5 text-gray-400 hover:text-gray-600 dark:text-gray-500 dark:hover:text-gray-300"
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
    </Link>
</template>
