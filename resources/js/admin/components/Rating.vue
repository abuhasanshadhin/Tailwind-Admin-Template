<template>
    <div class="flex space-x-2">
        <div
            v-for="index in maxRating"
            v-on="events(index)"
            class="rounded-full transition-colors"
            :class="[itemClasses(index), { 'cursor-pointer': interaction }]"
            :style="{ width: size, height: size }"
            :key="index"
        ></div>
    </div>
</template>

<script>
export default {
    props: {
        modelValue: {
            type: Number,
            default: 0,
        },
        maxRating: {
            type: Number,
            default: 5,
        },
        filledColor: {
            type: String,
            default: "bg-gray-500",
        },
        hoveredColor: {
            type: String,
            default: "",
        },
        emptyColor: {
            type: String,
            default: "bg-gray-300",
        },
        size: {
            type: String,
            default: "20px",
        },
        interaction: {
            type: Boolean,
            default: true,
        },
    },

    emits: ["update:modelValue"],

    data() {
        return {
            hoveredRating: 0,
        };
    },

    methods: {
        updateRating(index) {
            this.$emit("update:modelValue", index);
        },

        itemClasses(index) {
            if (index <= this.modelValue) {
                return this.filledColor;
            }
            if (index <= this.hoveredRating && this.hoveredRating !== 0) {
                return this.hoveredColor || this.filledColor;
            }
            return this.emptyColor;
        },

        events(index) {
            if (!this.interaction) return {};
            return {
                mouseover: () => (this.hoveredRating = index),
                mouseleave: () => (this.hoveredRating = 0),
                click: () => this.updateRating(index),
            };
        },
    },
};
</script>
