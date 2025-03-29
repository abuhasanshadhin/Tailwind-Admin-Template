<template>
    <div class="mb-4">
        <vLabel
            v-if="label || $slots['label']"
            :text="label"
            :required="required"
        >
            <slot name="label"></slot>
        </vLabel>
        <div
            v-if="helpText"
            class="text-xs mb-1 text-gray-500 dark:text-gray-400"
        >
            {{ helpText }}
        </div>
        <slot :inputClass="inputClass">
            <component
                :type="isTextarea ? undefined : type || 'text'"
                :is="isTextarea ? 'textarea' : 'input'"
                :rows="isTextarea ? rows : undefined"
                @input="$emit('update:modelValue', $event.target.value)"
                :value="modelValue"
                :class="inputClass"
            ></component
        ></slot>
        <div
            v-if="hintText"
            class="text-xs italic mt-1 text-gray-500 dark:text-gray-400"
        >
            {{ hintText }}
        </div>
        <Error v-if="validation.hasError(modelKey)">
            {{ validation.firstError(modelKey) }}
        </Error>
        <Error v-else-if="error">
            {{ error }}
        </Error>
    </div>
</template>

<script>
import vLabel from "./vLabel.vue";
import Error from "./Error.vue";

export default {
    components: {
        vLabel,
        Error,
    },

    props: {
        modelValue: {
            type: undefined,
        },
        label: {
            type: String,
            default: "",
        },
        type: {
            type: String,
            default: "",
        },
        required: {
            type: Boolean,
            default: false,
        },
        helpText: {
            type: String,
            default: "",
        },
        hintText: {
            type: String,
            default: "",
        },
        rows: {
            type: [String, Number],
            default: 4,
        },
        modelKey: {
            type: String,
            default: "",
        },
        error: {
            type: String,
            default: "",
        },
    },

    inject: {
        validation: {
            default: {
                hasError: () => {},
                firstError: () => {},
            },
        },
    },

    emits: ["update:modelValue"],

    data() {
        return {
            inputClass:
                "dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30",
        };
    },

    computed: {
        isTextarea() {
            return this.type === "textarea";
        },
    },
};
</script>
