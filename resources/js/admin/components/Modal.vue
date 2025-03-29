<template>
    <div
        v-if="modelValue"
        class="fixed top-0 right-0 left-0 inset-0 flex items-center justify-center p-5 overflow-y-auto z-99999"
    >
        <div class="fixed inset-0 h-full w-full bg-gray-400/50"></div>
        <div class="relative max-h-full">
            <div
                :style="{ width }"
                class="relative rounded-3xl bg-white p-6 dark:bg-gray-900 lg:p-10"
            >
                <button
                    type="button"
                    @click.prevent="close"
                    class="group absolute right-6 top-6 z-999 flex h-9 w-9 items-center justify-center rounded-full bg-gray-200 text-gray-500 transition-colors hover:bg-gray-300 hover:text-gray-500 dark:bg-gray-800 dark:hover:bg-gray-700 cursor-pointer"
                >
                    <fa :icon="['fas', 'times']" />
                </button>

                <h4
                    v-if="title"
                    class="mb-6 text-lg font-medium text-gray-800 dark:text-white/90"
                >
                    {{ title }}
                </h4>

                <slot></slot>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    props: {
        modelValue: {
            type: Boolean,
            default: false,
        },
        title: {
            type: String,
            default: "",
        },
        width: {
            type: String,
            default: "600px",
        },
    },

    emits: ["update:modelValue", "close"],

    methods: {
        close() {
            this.$emit("update:modelValue", false);
            this.$emit("close", false);
        },
    },
};
</script>
