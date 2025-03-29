<template>
    <div class="mx-auto max-w-screen-2xl p-4 md:p-6">
        <div
            class="rounded p-4 border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]"
        >
            <div
                class="flex flex-wrap justify-between items-center gap-3 border-b border-gray-200 pb-4 dark:border-gray-500"
            >
                <!-- Breadcrumb Start -->
                <nav>
                    <ol class="flex flex-wrap items-center gap-1.5">
                        <template v-for="(item, i) in breadcrumb">
                            <li v-if="breadcrumb.length !== i + 1">
                                <component
                                    :is="item.link ? 'RouterLink' : 'div'"
                                    v-bind="{ to: item.link }"
                                    class="inline-flex items-center gap-1.5 text-base text-gray-500 dark:text-gray-400"
                                    :class="
                                        item.link
                                            ? 'text-gray-700'
                                            : 'text-gray-500'
                                    "
                                >
                                    {{ item.name }}
                                    <fa
                                        :icon="['fas', 'angle-up']"
                                        class="rotate-90"
                                    />
                                </component>
                            </li>
                            <li
                                v-else
                                class="text-base text-gray-800 dark:text-white/90"
                            >
                                {{ item.name }}
                            </li>
                        </template>
                    </ol>
                </nav>
                <!-- Breadcrumb End -->

                <!-- Buttons Start -->
                <div v-if="buttons.length" class="flex flex-wrap gap-3">
                    <template v-for="button in buttons">
                        <vButton
                            v-if="$isObjShow(button)"
                            @click.prevent="invokeBtnHandler(button, $event)"
                            v-bind="button"
                        />
                    </template>
                </div>
                <!-- Buttons End -->
            </div>

            <div class="mt-4 min-h-[60vh]">
                <slot></slot>
            </div>
        </div>
    </div>
</template>

<script>
import vButton from "./vButton.vue";

export default {
    components: {
        vButton,
    },

    props: {
        breadcrumb: {
            type: Array,
            default: [],
        },
        buttons: {
            type: Array,
            default: [],
        },
    },

    methods: {
        invokeBtnHandler(button, e) {
            if (button.link instanceof Object) {
                this.$router.push(button.link);
            } else if (typeof button.handler === "function") {
                button.handler(e, button);
            }
            return {};
        },
    },
};
</script>
