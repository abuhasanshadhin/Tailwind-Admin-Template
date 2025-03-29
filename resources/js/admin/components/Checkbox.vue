<template>
    <label
        :for="id"
        class="flex cursor-pointer items-center text-sm font-medium text-gray-700 select-none dark:text-gray-400"
    >
        <div class="relative">
            <input
                :id="id"
                type="checkbox"
                v-model="vModelValue"
                :value="value"
                class="sr-only"
            />
            <div
                :class="
                    resolvedValue
                        ? 'border-brand-500 bg-brand-500'
                        : 'bg-transparent border-gray-300 dark:border-gray-700'
                "
                class="hover:border-brand-500 dark:hover:border-brand-500 mr-3 flex h-5 w-5 items-center justify-center rounded-md border-[1.25px]"
            >
                <span :class="resolvedValue ? '' : 'opacity-0'">
                    <svg
                        width="14"
                        height="14"
                        viewBox="0 0 14 14"
                        fill="none"
                        xmlns="http://www.w3.org/2000/svg"
                    >
                        <path
                            d="M11.6666 3.5L5.24992 9.91667L2.33325 7"
                            stroke="white"
                            stroke-width="1.94437"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        ></path>
                    </svg>
                </span>
            </div>
        </div>
        <div :class="labelClass">{{ label }}</div>
    </label>
</template>

<script>
import { uniqid, deepEqual } from "../_helpers";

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
        labelClass: {
            type: undefined,
            default: null,
        },
    },

    emits: ["update:modelValue", "change"],

    computed: {
        vModelValue: {
            get() {
                return this.modelValue;
            },
            set(value) {
                this.$emit("update:modelValue", value);
                this.$emit("change", value);
            },
        },
        resolvedValue() {
            if (Array.isArray(this.modelValue)) {
                return this.modelValue.some((item) => {
                    return deepEqual(item, this.value);
                });
            }
            return Boolean(this.modelValue);
        },
    },
};
</script>
