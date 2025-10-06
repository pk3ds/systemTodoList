<script setup lang="ts">
import InputError from '@/components/InputError.vue';
import DatePicker from '@/components/ui/DatePicker.vue';
import StatusBadge from '@/components/ui/StatusBadge.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, router, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';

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

interface StatusOption {
    value: string;
    label: string;
}

const props = defineProps<{
    task: Task;
    projects: Project[];
    statusOptions: StatusOption[];
}>();

const form = useForm({
    title: props.task.title,
    description: props.task.description || '',
    status: props.task.status,
    project_id: props.task.project?.id || null,
    due_date: props.task.due_date || null,
});

const submitting = ref(false);

const submit = () => {
    submitting.value = true;
    form.put(`/tasks/${props.task.id}`, {
        onSuccess: () => {
            // Success message will be shown by Inertia flash
        },
        onError: () => {
            submitting.value = false;
        },
        onFinish: () => {
            submitting.value = false;
        },
    });
};

const cancel = () => {
    router.get('/tasks');
};
</script>

<template>
    <Head title="Edit Task" />

    <AppLayout>
        <div class="py-8 sm:py-12">
            <div class="mx-auto max-w-3xl px-4 sm:px-6 lg:px-8">
                <!-- Header -->
                <div class="mb-8">
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-white">
                        Edit Task
                    </h1>
                    <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                        Update the task details and settings below.
                    </p>
                </div>

                <!-- Form Card -->
                <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
                    <form @submit.prevent="submit" class="p-6 sm:p-8">
                        <div class="space-y-6">
                    <!-- Title -->
                    <div>
                        <label
                            for="title"
                            class="block text-sm font-medium text-gray-700 dark:text-gray-300"
                        >
                            Task Title <span class="text-red-500 dark:text-red-400">*</span>
                        </label>
                        <input
                            id="title"
                            v-model="form.title"
                            type="text"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm dark:bg-gray-800 dark:text-white dark:border-gray-600 dark:focus:border-blue-400 dark:focus:ring-blue-400"
                            :class="{ 'border-red-500': form.errors.title }"
                            placeholder="Enter task title"
                        />
                        <InputError :message="form.errors.title" class="mt-1" />
                    </div>

                    <!-- Description -->
                    <div>
                        <label
                            for="description"
                            class="block text-sm font-medium text-gray-700 dark:text-gray-300"
                        >
                            Description
                        </label>
                        <textarea
                            id="description"
                            v-model="form.description"
                            rows="4"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm dark:bg-gray-800 dark:text-white dark:border-gray-600 dark:focus:border-blue-400 dark:focus:ring-blue-400"
                            :class="{
                                'border-red-500': form.errors.description,
                            }"
                            placeholder="Enter task description (optional)"
                        ></textarea>
                        <InputError
                            :message="form.errors.description"
                            class="mt-1"
                        />
                    </div>

                    <!-- Project -->
                    <div>
                        <label
                            for="project"
                            class="block text-sm font-medium text-gray-700 dark:text-gray-300"
                        >
                            Project
                        </label>
                        <select
                            id="project"
                            v-model="form.project_id"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm dark:bg-gray-800 dark:text-white dark:border-gray-600 dark:focus:border-blue-400 dark:focus:ring-blue-400"
                            :class="{
                                'border-red-500': form.errors.project_id,
                            }"
                        >
                            <option value="">
                                Select a project (optional)
                            </option>
                            <option value="none">No Project</option>
                            <option
                                v-for="project in projects"
                                :key="project.id"
                                :value="project.id"
                            >
                                {{ project.title }}
                            </option>
                        </select>
                        <InputError
                            :message="form.errors.project_id"
                            class="mt-1"
                        />
                    </div>

                    <!-- Status -->
                    <div>
                        <label
                            for="status"
                            class="block text-sm font-medium text-gray-700 dark:text-gray-300"
                        >
                            Status
                        </label>
                        <select
                            id="status"
                            v-model="form.status"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm dark:bg-gray-800 dark:text-white dark:border-gray-600 dark:focus:border-blue-400 dark:focus:ring-blue-400"
                            :class="{ 'border-red-500': form.errors.status }"
                        >
                            <option
                                v-for="option in statusOptions"
                                :key="option.value"
                                :value="option.value"
                            >
                                {{ option.label }}
                            </option>
                        </select>
                        <div class="mt-2">
                            <StatusBadge :status="form.status as any" />
                        </div>
                        <InputError
                            :message="form.errors.status"
                            class="mt-1"
                        />
                    </div>

                    <!-- Due Date -->
                    <div>
                        <label
                            for="due_date"
                            class="block text-sm font-medium text-gray-700 dark:text-gray-300"
                        >
                            Due Date
                        </label>
                        <DatePicker
                            v-model="form.due_date"
                            label="Due Date"
                            placeholder="Select a due date (optional)"
                        />
                        <InputError
                            :message="form.errors.due_date"
                            class="mt-1"
                        />
                    </div>

                            <!-- Form Actions -->
                            <div class="flex flex-col-reverse gap-3 border-t border-gray-200 pt-6 dark:border-gray-700 sm:flex-row sm:justify-end">
                                <button
                                    type="button"
                                    @click="cancel"
                                    class="inline-flex w-full justify-center items-center gap-2 rounded-lg border border-gray-300 bg-white px-5 py-2.5 text-sm font-medium text-gray-700 shadow-sm transition-colors hover:bg-gray-50 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600 sm:w-auto"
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
                                            d="M6 18L18 6M6 6l12 12"
                                        />
                                    </svg>
                                    Cancel
                                </button>
                                <button
                                    type="submit"
                                    :disabled="form.processing || submitting"
                                    class="inline-flex w-full justify-center items-center gap-2 rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-medium text-white shadow-sm transition-colors hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none disabled:cursor-not-allowed disabled:opacity-50 dark:bg-blue-500 dark:hover:bg-blue-600 sm:w-auto"
                                >
                                    <svg
                                        v-if="form.processing || submitting"
                                        class="h-4 w-4 animate-spin"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                    >
                                        <circle
                                            class="opacity-25"
                                            cx="12"
                                            cy="12"
                                            r="10"
                                            stroke="currentColor"
                                            stroke-width="4"
                                        ></circle>
                                        <path
                                            class="opacity-75"
                                            fill="currentColor"
                                            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
                                        ></path>
                                    </svg>
                                    <svg
                                        v-else
                                        class="h-4 w-4"
                                        fill="none"
                                        stroke="currentColor"
                                        viewBox="0 0 24 24"
                                    >
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M5 13l4 4L19 7"
                                        />
                                    </svg>
                                    {{ form.processing || submitting ? 'Updating...' : 'Update Task' }}
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
