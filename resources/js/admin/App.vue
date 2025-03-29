<template>
    <!-- ===== Page Wrapper Start ===== -->
    <div class="flex h-screen overflow-hidden">
        <!-- ===== Sidebar Start ===== -->
        <TheSidebar :config="config" />
        <!-- ===== Sidebar End ===== -->

        <!-- ===== Content Area Start ===== -->
        <div
            id="content__area"
            class="relative flex flex-1 flex-col overflow-y-auto overflow-x-hidden"
        >
            <!-- Small Device Overlay Start -->
            <div
                @click="config.sidebarToggle = false"
                :class="config.sidebarToggle ? 'block lg:hidden' : 'hidden'"
                class="fixed w-full h-screen z-9 bg-gray-900/50"
            ></div>
            <!-- Small Device Overlay End -->

            <!-- ===== Header Start ===== -->
            <TheHeader :config="config" />
            <!-- ===== Header End ===== -->

            <!-- ===== Main Content Start ===== -->
            <main>
                <RouterView />
            </main>
            <!-- ===== Main Content End ===== -->
        </div>
        <!-- ===== Content Area End ===== -->
    </div>
    <!-- ===== Page Wrapper End ===== -->

    <ScrollToTop />
</template>

<script>
import TheSidebar from "./shared/TheSidebar.vue";
import TheHeader from "./shared/TheHeader.vue";
import ScrollToTop from "./shared/ScrollToTop.vue";

export default {
    components: {
        TheSidebar,
        TheHeader,
        ScrollToTop,
    },

    data() {
        return {
            config: {
                darkMode: false,
                stickyMenu: false,
                sidebarToggle: false,
                scrollTop: false,
            },
        };
    },

    watch: {
        "config.darkMode": function (value) {
            ["dark", "bg-gray-900"].forEach((cn) => {
                document.body.classList.toggle(cn, value);
            });

            localStorage.setItem("darkMode", JSON.stringify(value));
        },
    },

    mounted() {
        this.config.darkMode = JSON.parse(localStorage.getItem("darkMode"));
    },
};
</script>
