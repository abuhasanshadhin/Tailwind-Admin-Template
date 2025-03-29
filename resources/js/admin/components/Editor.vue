<template>
    <Editor
        :init="editorConfig"
        :tinymce-script-src="tinymceScriptSrc"
        licenseKey="gpl"
    />
</template>

<script>
import Editor from "@tinymce/tinymce-vue";

const plugins = ["lists", "link"];

const toolbar = [
    "undo redo ",
    "blocks ",
    "bold italic underline strikethrough ",
    "backcolor forecolor ",
    "alignleft aligncenter alignright alignjustify ",
    "bullist numlist outdent indent ",
    "link",
];

export default {
    components: {
        Editor,
    },

    data() {
        return {
            editorConfig: {
                menubar: false,
                branding: false,
                plugins: plugins.join(" "),
                toolbar: toolbar.join(" | "),
                height: 300,
            },
        };
    },

    computed: {
        tinymceScriptSrc() {
            return window.location.origin + "/tinymce/tinymce.min.js";
        },
    },
};
</script>
