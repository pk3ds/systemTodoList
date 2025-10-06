<script setup lang="ts">
import { computed, ref } from 'vue';
import { router, usePage } from '@inertiajs/vue3';

interface StatusOption {
    value: string;
    label: string;
}

interface ProjectOption {
    value: string | null;
    label: string;
}

interface Props {
    statusOptions: StatusOption[];
    projectOptions: ProjectOption[];
    currentFilters: {
        status?: string;
        project_id?: string | null;
        sort?: string;
        order?: string;
    };
}

const props = defineProps<Props>();

const localFilters = ref({ ...props.currentFilters });

const updateFilters = () => {
    const query: Record<string, string> = {};

    if (localFilters.value.status && localFilters.value.status !== 'all') {
        query.status = localFilters.value.status;
    }

    if (localFilters.value.project_id) {
        query.project_id = localFilters.value.project_id || '';
    }

    if (localFilters.value.sort) {
        query.sort = localFilters.value.sort;
    }

    if (localFilters.value.order) {
        query.order = localFilters.value.order;
    }

    const page = usePage();
    router.get(page.url, query, {
        preserveState: true,
        replace: true,
    });
};

const resetFilters = () => {
    localFilters.value = {
        status: 'all',
        project_id: null,
        sort: 'created_at',
        order: 'desc',
    };
    updateFilters();
};

const sortBy = (field: string) => {
    if (localFilters.value.sort === field) {
        localFilters.value.order = localFilters.value.order === 'asc' ? 'desc' : 'asc';
    } else {
        localFilters.value.sort = field;
        localFilters.value.order = 'desc';
    }
    updateFilters();
};

const isSortedBy = (field: string) => {
    return localFilters.value.sort === field;
};

const getSortOrder = (field: string) => {
    return isSortedBy(field) ? localFilters.value.order : null;
};
</script>

<template>
    <div class="mb-6 flex flex-wrap items-center gap-4 rounded-lg bg-gray-50 p-4 dark:bg-gray-800">
        <!-- Status Filter -->
        <div class="flex items-center gap-2">
            <label for="status-filter" class="text-sm font-medium text-gray-700 dark:text-gray-300">
                Status:
            </label>
            <select
                id="status-filter"
                v-model="localFilters.status"
                @change="updateFilters"
                class="rounded-md border-gray-300 bg-white shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:border-blue-400 dark:focus:ring-blue-400 sm:text-sm"
            >
                <option value="all">All</option>
                <option
                    v-for="option in statusOptions"
                    :key="option.value"
                    :value="option.value"
                >
                    {{ option.label }}
                </option>
            </select>
        </div>

        <!-- Project Filter -->
        <div v-if="projectOptions.length > 0" class="flex items-center gap-2">
            <label for="project-filter" class="text-sm font-medium text-gray-700 dark:text-gray-300">
                Project:
            </label>
            <select
                id="project-filter"
                v-model="localFilters.project_id"
                @change="updateFilters"
                class="rounded-md border-gray-300 bg-white shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:focus:border-blue-400 dark:focus:ring-blue-400 sm:text-sm"
            >
                <option value="">All Projects</option>
                <option
                    v-for="option in projectOptions"
                    :key="option.value || 'none'"
                    :value="option.value"
                >
                    {{ option.label }}
                </option>
            </select>
        </div>

        <!-- Sort Options -->
        <div class="flex items-center gap-2">
            <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Sort by:</span>
            <button
                @click="sortBy('created_at')"
                class="flex items-center gap-1 text-sm text-gray-600 transition-colors hover:text-gray-900 dark:text-gray-400 dark:hover:text-gray-200"
            >
                Created
                <span
                    v-if="getSortOrder('created_at')"
                    class="text-xs"
                >
                    {{ getSortOrder('created_at') === 'asc' ? '↑' : '↓' }}
                </span>
            </button>
            <button
                @click="sortBy('due_date')"
                class="flex items-center gap-1 text-sm text-gray-600 transition-colors hover:text-gray-900 dark:text-gray-400 dark:hover:text-gray-200"
            >
                Due Date
                <span
                    v-if="getSortOrder('due_date')"
                    class="text-xs"
                >
                    {{ getSortOrder('due_date') === 'asc' ? '↑' : '↓' }}
                </span>
            </button>
            <button
                @click="sortBy('title')"
                class="flex items-center gap-1 text-sm text-gray-600 transition-colors hover:text-gray-900 dark:text-gray-400 dark:hover:text-gray-200"
            >
                Title
                <span
                    v-if="getSortOrder('title')"
                    class="text-xs"
                >
                    {{ getSortOrder('title') === 'asc' ? '↑' : '↓' }}
                </span>
            </button>
        </div>

        <!-- Reset Button -->
        <button
            @click="resetFilters"
            class="ml-auto text-sm text-gray-600 transition-colors hover:text-gray-900 dark:text-gray-400 dark:hover:text-gray-200"
        >
            Reset Filters
        </button>
    </div>
</template>
