<script setup lang="ts">
import { computed } from 'vue';

const props = withDefaults(
    defineProps<{
        current: number;
        total: number;
        showLabel?: boolean;
        size?: 'sm' | 'md' | 'lg';
        color?: 'blue' | 'green' | 'purple' | 'gray';
    }>(),
    {
        showLabel: true,
        size: 'md',
        color: 'blue',
    }
);

const percentage = computed(() => {
    if (props.total === 0) return 0;
    return Math.round((props.current / props.total) * 100);
});

const heightClass = computed(() => {
    return {
        sm: 'h-1.5',
        md: 'h-2',
        lg: 'h-3',
    }[props.size];
});

const colorClass = computed(() => {
    return {
        blue: 'bg-blue-600 dark:bg-blue-500',
        green: 'bg-green-600 dark:bg-green-500',
        purple: 'bg-purple-600 dark:bg-purple-500',
        gray: 'bg-gray-600 dark:bg-gray-500',
    }[props.color];
});
</script>

<template>
    <div class="w-full">
        <div
            v-if="showLabel"
            class="mb-1 flex items-center justify-between text-xs text-gray-600 dark:text-gray-400"
        >
            <span>{{ current }} / {{ total }}</span>
            <span>{{ percentage }}%</span>
        </div>
        <div
            class="w-full overflow-hidden rounded-full bg-gray-200 dark:bg-gray-700"
            :class="heightClass"
        >
            <div
                :class="[heightClass, colorClass]"
                :style="{ width: `${percentage}%` }"
                class="transition-all duration-300 ease-out"
            />
        </div>
    </div>
</template>
