<script setup lang="ts">
import { computed } from 'vue';

interface Props {
    title: string;
    description?: string;
    icon?: string;
    action?: {
        label: string;
        onClick: () => void;
    };
}

const props = withDefaults(defineProps<Props>(), {
    description: 'No data available',
});

const defaultIcons = {
    projects: 'Folder',
    tasks: 'CheckSquare',
    default: 'Inbox',
};

const iconName = computed(() => props.icon || defaultIcons.default as string);
</script>

<template>
    <div class="flex flex-col items-center justify-center rounded-lg border border-dashed border-gray-300 bg-gray-50 p-12 text-center">
        <div class="mb-4 flex h-12 w-12 items-center justify-center rounded-full bg-gray-100">
            <slot name="icon">
                <component
                    :is="iconName"
                    class="h-6 w-6 text-gray-400"
                />
            </slot>
        </div>

        <h3 class="mb-2 text-lg font-medium text-gray-900">
            {{ title }}
        </h3>

        <p v-if="description" class="mb-6 text-sm text-gray-500">
            {{ description }}
        </p>

        <div v-if="action" class="flex space-x-3">
            <button
                @click="action.onClick"
                class="inline-flex items-center rounded-md border border-transparent bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2"
            >
                {{ action.label }}
            </button>
        </div>

        <slot />
    </div>
</template>
