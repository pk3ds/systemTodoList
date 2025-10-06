<script setup lang="ts">
interface Props {
    show: boolean;
    text?: string;
    size?: 'sm' | 'md' | 'lg';
}

const props = withDefaults(defineProps<Props>(), {
    text: 'Loading...',
    size: 'md',
});
</script>

<template>
    <Teleport to="body">
        <Transition
            enter-active-class="transition-opacity duration-300"
            enter-from-class="opacity-0"
            enter-to-class="opacity-100"
            leave-active-class="transition-opacity duration-300"
            leave-from-class="opacity-100"
            leave-to-class="opacity-0"
        >
            <div
                v-if="props.show"
                class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50"
            >
                <div class="flex flex-col items-center justify-center space-y-2 rounded-lg bg-white p-6 shadow-lg">
                    <svg
                        :class="{
                            'h-4 w-4': props.size === 'sm',
                            'h-6 w-6': props.size === 'md',
                            'h-8 w-8': props.size === 'lg',
                        }"
                        class="animate-spin text-blue-600"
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
                    <span class="text-sm font-medium text-gray-700">{{ props.text }}</span>
                </div>
            </div>
        </Transition>
    </Teleport>
</template>
