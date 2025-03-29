import { computed } from "vue";
import { Validator, mixin } from "simple-vue3-validator";
import { mbToBytes, resolveImage } from "../_helpers";

export default {
    mixins: [mixin],

    provide() {
        return {
            validation: computed(() => this.validation),
        };
    },

    methods: {
        $validator(value) {
            return Validator.value(value);
        },

        $customValidator(callback) {
            return Validator.custom(callback);
        },

        $fileValidator(value, options = {}) {
            const OPTIONS = {
                required: false,
                size: 2, // MB
                dimensions: [1920, 1080], // [w, h] for exact OR { min: [w, h], max: [w, h] }
                ...options,
            };

            return this.$customValidator(async () => {
                if (OPTIONS.required && Validator.isEmpty(value)) {
                    return "Required.";
                }

                if (!(value instanceof File)) return;

                if (OPTIONS.size && value.size > mbToBytes(OPTIONS.size)) {
                    return `Max ${OPTIONS.size} MB.`;
                }

                if (OPTIONS.dimensions) {
                    const { width, height } = await resolveImage(value);

                    if (Array.isArray(OPTIONS.dimensions)) {
                        const [w, h] = OPTIONS.dimensions;
                        if (width !== w || height !== h) return `${w}x${h} required.`;
                    } else if (typeof OPTIONS.dimensions === "object") {
                        if (OPTIONS.dimensions.min) {
                            const [w, h] = OPTIONS.dimensions.min;
                            if (width < w || height < h) return `Min ${w}x${h}.`;
                        }
                        if (OPTIONS.dimensions.max) {
                            const [w, h] = OPTIONS.dimensions.max;
                            if (width > w || height > h) return `Max ${w}x${h}.`;
                        }
                    }
                }
            });
        },
    },
}