<script setup lang="ts">
import { computed } from 'vue';

type StatusType = 'planned' | 'on_hold' | 'ongoing' | 'done';

interface Props {
    status: StatusType;
}

const props = defineProps<Props>();

const statusConfig = {
    planned: {
        label: 'Planned',
        color: 'bg-blue-100 text-blue-800',
        borderColor: 'border-blue-200',
    },
    on_hold: {
        label: 'On Hold',
        color: 'bg-yellow-100 text-yellow-800',
        borderColor: 'border-yellow-200',
    },
    ongoing: {
        label: 'Ongoing',
        color: 'bg-green-100 text-green-800',
        borderColor: 'border-green-200',
    },
    done: {
        label: 'Done',
        color: 'bg-gray-100 text-gray-800',
        borderColor: 'border-gray-200',
    },
};

const config = computed(() => statusConfig[props.status]);
</script>

<template>
    <span
        :class="config.color"
        class="rounded-full px-2 py-1 text-xs font-medium"
    >
        {{ config.label }}
    </span>
</template>
