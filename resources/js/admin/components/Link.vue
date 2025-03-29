<template>
    <a
        href="#"
        class="text-sm border-b border-b-gray-500 relative cursor-pointer dark:text-white/90"
    >
        <span v-if="icon" class="text-xs">
            <fa :icon="icon" />
        </span>
        <span :class="{ 'ml-1': icon }">{{ text }}</span>
    </a>
</template>

<script>
export default {
    props: {
        icon: {
            type: [String, Array],
            default: "",
        },
        text: {
            type: String,
            default: "",
        },
    },
};
</script>
