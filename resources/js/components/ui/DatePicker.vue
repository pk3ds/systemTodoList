<script setup lang="ts">
import { computed } from 'vue';

interface Props {
    modelValue: string | null;
    label?: string;
    placeholder?: string;
    disabled?: boolean;
    required?: boolean;
}

interface Emits {
    (e: 'update:modelValue', value: string | null): void;
}

const props = withDefaults(defineProps<Props>(), {
    label: 'Date',
    placeholder: 'Select a date',
    disabled: false,
    required: false,
});

const emit = defineEmits<Emits>();

const inputValue = computed({
    get: () => props.modelValue,
    set: (value) => emit('update:modelValue', value),
});

const handleInput = (event: Event) => {
    const target = event.target as HTMLInputElement;
    emit('update:modelValue', target.value || null);
};
</script>

<template>
    <div class="space-y-2">
        <label v-if="label" class="block text-sm font-medium text-gray-700">
            {{ label }}
            <span v-if="required" class="text-red-500">*</span>
        </label>
        <input
            :type="'date'"
            :value="inputValue"
            :placeholder="placeholder"
            :disabled="disabled"
            :required="required"
            @input="handleInput"
            class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 sm:text-sm"
        />
    </div>
</template>
