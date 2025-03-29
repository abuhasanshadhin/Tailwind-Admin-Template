<template>
    <label
        :for="id"
        class="flex cursor-pointer items-center text-sm font-medium text-gray-700 select-none dark:text-gray-400"
    >
        <div class="relative">
            <input
                :id="id"
                type="radio"
                v-model="vModelValue"
                :value="value"
                class="sr-only"
            />
            <div
                :class="{
                    'border-brand-500 bg-brand-500': isEqualValue,
                    'bg-transparent border-gray-300 dark:border-gray-700':
                        !isEqualValue,
                }"
                class="hover:border-brand-500 dark:hover:border-brand-500 mr-3 flex h-5 w-5 items-center justify-center rounded-full border-[1.25px] border-brand-500"
            >
                <span
                    class="h-2 w-2 rounded-full bg-white"
                    :class="
                        isEqualValue ? 'bg-white' : 'bg-white dark:bg-[#171f2e]'
                    "
                ></span>
            </div>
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
        value: {
            type: undefined,
            default: false,
        },
    },

    emits: ["update:modelValue"],

    computed: {
        vModelValue: {
            get() {
                return this.modelValue;
            },
            set(value) {
                this.$emit("update:modelValue", value);
            },
        },
        isEqualValue() {
            return this.modelValue === this.value;
        },
    },
};
</script>
