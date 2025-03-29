<template>
    <button
        type="button"
        :class="[{ 'cursor-pointer': !loading }, colorClasses]"
        class="flex items-center gap-x-2 rounded px-4 py-2 text-sm shadow-sm border"
        :disabled="loading"
    >
        <Spinner v-if="loading" />
        <fa v-else-if="icon" :icon="icon" />
        <slot>{{ text }}</slot>
    </button>
</template>

<script>
import Spinner from "./Spinner.vue";

export default {
    components: {
        Spinner,
    },

    props: {
        icon: {
            type: [Array, String],
            default: "",
        },
        text: {
            type: String,
            default: "",
        },
        loading: {
            type: Boolean,
            default: false,
        },
        color: {
            type: String,
            default: "black", // black|white
        },
    },

    computed: {
        colorClasses() {
            const colors = {
                black: "border-black bg-gray-800 text-white hover:bg-gray-600 disabled:bg-gray-500 disabled:border-gray-500 dark:bg-gray-700 dark:hover:bg-gray-600",
                white: "border-gray-300 bg-white text-black hover:bg-gray-300 dark:bg-gray-300 dark:hover:bg-gray-400",
                gray: "border-gray-500 bg-gray-300 text-black hover:bg-gray-400 dark:bg-gray-400 dark:hover:bg-gray-500",
                red: "border-red-300 bg-red-500 text-white hover:bg-red-300 dark:bg-red-300 dark:hover:bg-red-400",
            };

            return colors[this.color] || null;
        },
    },
};
</script>
