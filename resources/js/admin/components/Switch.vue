<template>
    <label
        :for="id"
        class="flex cursor-pointer items-center gap-3 text-sm font-medium text-gray-700 select-none dark:text-gray-400"
    >
        <div class="relative">
            <input
                :id="id"
                type="checkbox"
                :checked="modelValue"
                @change="handleChange"
                class="sr-only"
            />
            <div
                class="block h-6 w-11 rounded-full"
                :class="
                    modelValue
                        ? 'bg-primary'
                        : 'bg-gray-200 dark:bg-white/10'
                "
            ></div>
            <div
                :class="modelValue ? 'translate-x-full' : 'translate-x-0'"
                class="shadow-theme-sm absolute top-0.5 left-0.5 h-5 w-5 rounded-full bg-white duration-300 ease-linear"
            ></div>
        </div>
        <div>{{ label }}</div>
    </label>
</template>

<script>
import { uniqid } from "../_helpers";

export default {
    props: {
        modelValue: {
            type: undefined,
        },
        label: {
            type: String,
            default: "",
        },
        id: {
            type: String,
            default: () => uniqid(),
        },
    },

    emits: ["update:modelValue"],

    methods: {
        handleChange(e) {
            this.$emit("update:modelValue", e.target.checked);
        },
    },
};
</script>
