<script setup lang="ts">
interface Props {
    rows?: number;
    width?: string;
    height?: string;
    animated?: boolean;
    class?: string;
}

const props = withDefaults(defineProps<Props>(), {
    rows: 3,
    width: '100%',
    height: '1rem',
    animated: true,
});
</script>

<template>
    <div :class="props.class" class="space-y-4">
        <div
            v-for="i in props.rows"
            :key="i"
            class="flex space-x-4"
        >
            <div
                :style="{ width: props.width, height: props.height }"
                class="rounded bg-gray-200"
                :class="{
                    'animate-pulse': props.animated,
                }"
            ></div>
        </div>
    </div>
</template>
