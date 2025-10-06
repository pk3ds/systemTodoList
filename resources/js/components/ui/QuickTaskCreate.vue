<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

const props = withDefaults(
    defineProps<{
        projectId?: number;
        defaultStatus?: string;
    }>(),
    {
        defaultStatus: 'planned',
    }
);

const emit = defineEmits<{
    created: [];
}>();

const isCreating = ref(false);
const taskTitle = ref('');
const isSubmitting = ref(false);

const startCreating = () => {
    isCreating.value = true;
    setTimeout(() => {
        document.getElementById('quick-task-input')?.focus();
    }, 50);
};

const cancel = () => {
    isCreating.value = false;
    taskTitle.value = '';
};

const createTask = () => {
    if (!taskTitle.value.trim()) {
        cancel();
        return;
    }

    isSubmitting.value = true;

    router.post(
        '/tasks',
        {
            title: taskTitle.value,
            status: props.defaultStatus,
            project_id: props.projectId,
        },
        {
            preserveScroll: true,
            preserveState: true,
            onSuccess: () => {
                taskTitle.value = '';
                isCreating.value = false;
                emit('created');
            },
            onFinish: () => {
                isSubmitting.value = false;
            },
        }
    );
};

const handleKeydown = (e: KeyboardEvent) => {
    if (e.key === 'Escape') {
        cancel();
    } else if (e.key === 'Enter' && !e.shiftKey) {
        e.preventDefault();
        createTask();
    }
};
</script>

<template>
    <div class="w-full">
        <div v-if="!isCreating" class="group">
            <button
                @click="startCreating"
                class="flex w-full items-center gap-2 rounded-lg border-2 border-dashed border-gray-300 px-4 py-3 text-left text-sm text-gray-500 transition-all hover:border-gray-400 hover:bg-gray-50 dark:border-gray-600 dark:text-gray-400 dark:hover:border-gray-500 dark:hover:bg-gray-800"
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
                        d="M12 4v16m8-8H4"
                    />
                </svg>
                <span>Add a task...</span>
            </button>
        </div>

        <div
            v-else
            class="rounded-lg border border-gray-300 bg-white shadow-sm dark:border-gray-600 dark:bg-gray-800"
        >
            <input
                id="quick-task-input"
                v-model="taskTitle"
                type="text"
                placeholder="Task name"
                @keydown="handleKeydown"
                :disabled="isSubmitting"
                class="w-full rounded-lg border-0 px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-800 dark:text-white dark:placeholder-gray-400"
            />
            <div
                class="flex items-center justify-between border-t border-gray-200 px-3 py-2 dark:border-gray-700"
            >
                <span class="text-xs text-gray-500 dark:text-gray-400">
                    Press Enter to save, Esc to cancel
                </span>
                <div class="flex gap-2">
                    <button
                        @click="cancel"
                        type="button"
                        :disabled="isSubmitting"
                        class="rounded px-3 py-1 text-xs text-gray-600 hover:bg-gray-100 disabled:opacity-50 dark:text-gray-400 dark:hover:bg-gray-700"
                    >
                        Cancel
                    </button>
                    <button
                        @click="createTask"
                        type="button"
                        :disabled="isSubmitting"
                        class="rounded bg-blue-600 px-3 py-1 text-xs text-white hover:bg-blue-700 disabled:opacity-50 dark:bg-blue-500 dark:hover:bg-blue-600"
                    >
                        {{ isSubmitting ? 'Creating...' : 'Add task' }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>
