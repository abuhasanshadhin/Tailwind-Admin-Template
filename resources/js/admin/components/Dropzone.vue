<template>
    <div
        v-bind="dropzone.getRootProps()"
        class="border border-2 border-dashed border-gray-300 rounded-lg p-2 cursor-pointer"
        :class="{ 'border-gray-500': dropzone.isDragActive }"
    >
        <input v-bind="dropzone.getInputProps()" />
        <div
            class="h-full flex justify-center items-center p-2 border border-2 border-dashed rounded border-gray-300"
        >
            <div v-if="dropzone.isDragActive" class="text-xs text-gray-500">
                Drop the files here...
            </div>
            <template v-else-if="files.length">
                <img
                    v-for="file in files"
                    :src="file"
                    :style="{
                        width: previewDimensions[0],
                        height: previewDimensions[1],
                    }"
                    alt="file"
                />
            </template>
            <div v-else class="flex items-center gap-x-2 text-gray-500">
                <fa :icon="['fas', 'cloud-upload-alt']" />
                <span class="text-xs">{{ placeholder }}</span>
            </div>
        </div>
    </div>
</template>

<script>
import { useDropzone } from "vue3-dropzone";
import toast from "../plugins/izitoast";

export default {
    props: {
        modelValue: {
            type: [Array, File, String],
            default: "",
        },
        options: {
            type: Object,
            default: {},
        },
        multiple: {
            type: Boolean,
            default: false,
        },
        previewDimensions: {
            type: Array,
            default: ["50px", "50px"],
        },
        placeholder: {
            type: String,
            default: ({ multiple }) => {
                return `Drag and drop ${
                    multiple ? "files" : "file"
                } here or click to upload`;
            },
        },
    },

    emits: ["update:modelValue"],

    data() {
        return {
            dropzone: useDropzone({
                onDrop: this.onDrop,
                multiple: this.multiple,
                ...this.options,
            }),
        };
    },

    computed: {
        files() {
            const files = [];
            if (!this.modelValue) return files;

            if (Array.isArray(this.modelValue)) {
                this.modelValue.forEach((file) => {
                    if (file instanceof File) {
                        files.push(URL.createObjectURL(file));
                    } else if (typeof file === "string") {
                        files.push(this.$fileUrl(file));
                    }
                });
            } else if (this.modelValue instanceof File) {
                files.push(URL.createObjectURL(this.modelValue));
            } else if (typeof this.modelValue === "string") {
                files.push(this.$fileUrl(this.modelValue));
            }

            return files;
        },
    },

    methods: {
        onDrop(acceptFiles, rejectReasons) {
            if (rejectReasons.length) {
                toast.warning({
                    message: this.dataGet(
                        rejectReasons,
                        "0.errors.0.message",
                        "Something went wrong."
                    ),
                    position: "topRight",
                });
            } else {
                this.$emit(
                    "update:modelValue",
                    this.multiple ? acceptFiles : acceptFiles[0]
                );
            }
        },
    },
};
</script>
