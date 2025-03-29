<template>
    <label
        class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-400"
    >
        <slot>{{ text }}</slot>
        <span v-if="required" class="text-red-500 ml-1">*</span>
    </label>
</template>

<script>
export default {
    props: {
        text: {
            type: String,
            default: "",
        },
        required: {
            type: Boolean,
            default: false,
        },
    },
};
</script>
