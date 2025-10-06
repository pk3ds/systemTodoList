<script setup lang="ts">
interface Props {
    size?: 'sm' | 'md' | 'lg';
    text?: string;
    centered?: boolean;
}

const props = withDefaults(defineProps<Props>(), {
    size: 'md',
    centered: false,
});

const sizeClasses = {
    sm: 'h-4 w-4',
    md: 'h-6 w-6',
    lg: 'h-8 w-8',
};
</script>

<template>
    <div :class="{ 'flex items-center justify-center min-h-[200px]': props.centered }" class="w-full">
        <div class="flex flex-col items-center justify-center space-y-2">
            <svg
                :class="sizeClasses[props.size]"
                class="animate-spin text-gray-400"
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
            <span v-if="props.text" class="text-sm text-gray-500">{{ props.text }}</span>
        </div>
    </div>
</template>
