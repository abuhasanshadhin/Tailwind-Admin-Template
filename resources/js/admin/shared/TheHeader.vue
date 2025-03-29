<template>
    <div
        class="sticky top-0 flex w-full bg-white border-gray-200 z-999 dark:border-gray-800 dark:bg-gray-900 lg:border-b"
    >
        <div
            class="flex flex-col items-center justify-between flex-grow lg:flex-row lg:px-6"
        >
            <div
                class="flex items-center justify-between w-full gap-2 px-3 py-3 border-b border-gray-200 dark:border-gray-800 sm:gap-4 lg:justify-normal lg:border-b-0 lg:px-0 lg:py-4"
            >
                <!-- Hamburger Toggle BTN -->
                <button
                    type="button"
                    @click.stop="config.sidebarToggle = !config.sidebarToggle"
                    class="flex items-center justify-center w-10 h-10 cursor-pointer text-gray-500 border-gray-200 rounded-lg z-99999 dark:border-gray-800 dark:text-gray-400 lg:h-11 lg:w-11 lg:border"
                    :class="
                        config.sidebarToggle
                            ? 'lg:bg-transparent dark:lg:bg-transparent bg-gray-100 dark:bg-gray-800'
                            : ''
                    "
                >
                    <div class="hidden lg:block">
                        <fa :icon="['fa', 'bars']" />
                    </div>

                    <div
                        class="lg:hidden"
                        :class="{
                            hidden: config.sidebarToggle,
                            'block lg:hidden': !config.sidebarToggle,
                        }"
                    >
                        <fa :icon="['fa', 'bars']" />
                    </div>

                    <div
                        :class="{
                            hidden: !config.sidebarToggle,
                            'block lg:hidden': config.sidebarToggle,
                        }"
                    >
                        <fa :icon="['fa', 'times']" />
                    </div>
                </button>
                <!-- Hamburger Toggle BTN -->

                <a href="/admin/app" class="lg:hidden">
                    <!-- logo light -->
                    <img
                        class="h-12 dark:hidden"
                        src="/assets/img/arc-logo.png"
                        alt="Logo"
                    />

                    <!-- logo dark -->
                    <img
                        class="h-12 hidden dark:block"
                        src="/assets/img/arc-logo.png"
                        alt="Logo"
                    />
                </a>

                <!-- Application nav menu button -->
                <button
                    class="flex items-center justify-center w-10 h-10 text-gray-700 rounded-lg z-99999 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-800 lg:hidden"
                    :class="menuToggle ? 'bg-gray-100 dark:bg-gray-800' : ''"
                    @click.stop="menuToggle = !menuToggle"
                >
                    <fa :icon="['fas', 'ellipsis-h']" />
                </button>
                <!-- Application nav menu button -->
            </div>

            <div
                :class="menuToggle ? 'flex' : 'hidden'"
                class="items-center justify-between w-full gap-4 px-5 py-4 shadow-theme-md lg:flex lg:justify-end lg:px-0 lg:shadow-none"
            >
                <div class="flex items-center gap-2 2xsm:gap-3">
                    <!-- Dark Mode Toggler -->
                    <button
                        class="relative flex items-center justify-center text-gray-500 transition-colors bg-white border border-gray-200 rounded-full hover:text-dark-900 h-11 w-11 hover:bg-gray-100 hover:text-gray-700 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-400 dark:hover:bg-gray-800 dark:hover:text-white"
                        @click.prevent="config.darkMode = !config.darkMode"
                    >
                        <div class="hidden dark:block">
                            <fa :icon="['fa', 'sun']" />
                        </div>
                        <div class="dark:hidden">
                            <fa :icon="['fa', 'moon']" />
                        </div>
                    </button>
                    <!-- Dark Mode Toggler -->

                    <!-- Notification Menu Area -->
                    <NotificationDropdown />
                    <!-- Notification Menu Area -->
                </div>

                <!-- User Area -->
                <UserDropdown />
                <!-- User Area -->
            </div>
        </div>
    </div>
</template>

<script>
import NotificationDropdown from "./NotificationDropdown.vue";
import UserDropdown from "./UserDropdown.vue";

export default {
    components: {
        NotificationDropdown,
        UserDropdown,
    },

    props: {
        config: {
            type: Object,
            default: {
                sidebarToggle: false,
                darkMode: false,
            },
        },
    },

    data() {
        return {
            menuToggle: false,
        };
    },
};
</script>
