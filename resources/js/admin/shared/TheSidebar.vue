<template>
    <div
        :class="
            config.sidebarToggle
                ? 'translate-x-0 lg:w-[90px]'
                : '-translate-x-full'
        "
        class="sidebar fixed left-0 top-0 z-999 flex h-screen w-[290px] flex-col overflow-y-hidden border-r px-5 border-gray-800 bg-secondary lg:static lg:translate-x-0"
    >
        <!-- SIDEBAR HEADER -->
        <div class="flex justify-center items-center gap-2 py-5">
            <a href="/admin/app">
                <span
                    class="logo"
                    :class="config.sidebarToggle ? 'hidden' : ''"
                >
                    <!-- logo light -->
                    <img
                        class="h-20 dark:hidden"
                        src="/assets/img/arc-logo.png"
                        alt="Logo"
                    />

                    <!-- logo dark -->
                    <img
                        class="h-20 hidden dark:block"
                        src="/assets/img/arc-logo.png"
                        alt="Logo"
                    />
                </span>

                <!-- logo icon -->
                <img
                    class="h-15 logo-icon"
                    :class="config.sidebarToggle ? 'lg:block' : 'hidden'"
                    src="/assets/img/arc-logo.png"
                    alt="Logo"
                />
            </a>
        </div>
        <!-- SIDEBAR HEADER -->

        <div
            class="flex flex-col overflow-y-auto duration-300 ease-linear no-scrollbar"
        >
            <!-- Sidebar Menu -->
            <nav>
                <!-- Menu Group -->
                <div v-for="group in menuGroups">
                    <h3
                        v-if="group.name"
                        class="mb-4 text-xs uppercase leading-[20px] text-gray-400"
                    >
                        <span
                            class="menu-group-title"
                            :class="{ 'lg:hidden': config.sidebarToggle }"
                        >
                            {{ group.name }}
                        </span>

                        <div
                            class="menu-group-icon"
                            :class="{
                                hidden: !config.sidebarToggle,
                                'lg:flex lg:justify-center hidden':
                                    config.sidebarToggle,
                            }"
                        >
                            <fa :icon="['fas', 'ellipsis-h']" />
                        </div>
                    </h3>

                    <ul class="flex flex-col gap-4 mb-6">
                        <!-- Menu Item Dashboard -->
                        <template v-for="(item, index) in group.items">
                            <li
                                v-if="
                                    item.link
                                        ? $isObjShow(item, [index])
                                        : hasVisibleChildren(item)
                                "
                            >
                                <component
                                    :is="item.link ? 'RouterLink' : 'a'"
                                    @click.prevent="
                                        handleItemClick(item, index)
                                    "
                                    :[urlAttrName(item)]="item.link || '#'"
                                    class="menu-item group"
                                    :class="
                                        item.$active ||
                                        item['$isChildrenVisible']
                                            ? 'menu-item-active'
                                            : 'menu-item-inactive'
                                    "
                                >
                                    <fa :icon="item.icon" />

                                    <div
                                        class="flex flex-1 justify-between items-center"
                                    >
                                        <span
                                            class="menu-item-text text-sm"
                                            :class="{
                                                'lg:hidden':
                                                    config.sidebarToggle,
                                            }"
                                        >
                                            {{ item.name }}
                                        </span>

                                        <div
                                            v-if="item.children"
                                            class="menu-item-arrow"
                                            :class="{
                                                'lg:hidden':
                                                    config.sidebarToggle,
                                                'rotate-180':
                                                    !item['$isChildrenVisible'],
                                            }"
                                        >
                                            <fa :icon="['fas', 'angle-up']" />
                                        </div>
                                    </div>
                                </component>

                                <!-- Dropdown Menu Start -->
                                <div
                                    v-if="item['$isChildrenVisible']"
                                    class="overflow-hidden transform translate"
                                >
                                    <ul
                                        :class="{
                                            flex: !config.sidebarToggle,
                                            'lg:hidden': config.sidebarToggle,
                                        }"
                                        class="flex flex-col gap-1 mt-2 menu-dropdown pl-9"
                                    >
                                        <li v-for="(child, i) in item.children">
                                            <component
                                                v-if="$isObjShow(child, [i])"
                                                :is="
                                                    child.link
                                                        ? 'RouterLink'
                                                        : 'a'
                                                "
                                                @click.prevent="
                                                    handleItemClick(child, i)
                                                "
                                                :[urlAttrName(child)]="
                                                    child.link || '#'
                                                "
                                                class="menu-dropdown-item group text-sm"
                                                :class="
                                                    child['$active']
                                                        ? 'menu-dropdown-item-active'
                                                        : 'menu-dropdown-item-inactive'
                                                "
                                            >
                                                <fa :icon="child.icon" />
                                                {{ child.name }}
                                            </component>
                                        </li>
                                    </ul>
                                </div>
                                <!-- Dropdown Menu End -->
                            </li>
                        </template>

                        <!-- Menu Item Dashboard -->
                    </ul>
                </div>
            </nav>
            <!-- Sidebar Menu -->
        </div>
    </div>
</template>

<script>
import menuGroups from "../_menu";

export default {
    props: {
        config: {
            type: Object,
            default: {
                sidebarToggle: false,
            },
        },
    },

    data() {
        return {
            menuGroups,
        };
    },

    mounted() {
        this.addPropsToMenuItem();
        this.trackActiveMenuItem();
    },

    methods: {
        hasVisibleChildren(item) {
            if (!item.children) return true;
            return item.children.some((child) => this.$isObjShow(child));
        },

        handleItemClick(item, index) {
            if (typeof item.handler === "function") {
                item.handler(item, index);
            } else if (item.children) {
                this.visibilityToggle(item, index);
            }
        },

        trackActiveMenuItem() {
            this.$watch(
                () => this.$route,
                (to) => {
                    const isActive = (route, item) => {
                        return typeof item.active === "function"
                            ? item.active(route)
                            : item.link.name === route.name;
                    };

                    this.menuGroups.forEach((group) => {
                        group.items.forEach((item) => {
                            if (item.children) {
                                item.children.forEach((child) => {
                                    if (!child.link) return;
                                    child["$active"] = isActive(to, child);
                                });

                                item["$isChildrenVisible"] = item.children.some(
                                    (child) => child["$active"]
                                );
                            } else if (item.link) {
                                item.$active = isActive(to, item);
                            }
                        });
                    });
                }
            );
        },

        addPropsToMenuItem() {
            this.menuGroups.forEach((group) => {
                group.items.forEach((item) => {
                    if (item.children) {
                        item["$isChildrenVisible"] = false;
                        item.children.forEach((child) => {
                            child["$active"] = false;
                        });
                    } else {
                        item["$active"] = false;
                    }
                });
            });
        },

        urlAttrName(item) {
            return item.link ? "to" : "href";
        },

        visibilityToggle(item, index) {
            if (!item.children) return;
            this.hideVisibleChildren(index);
            item["$isChildrenVisible"] = !item["$isChildrenVisible"];
        },

        hideVisibleChildren(exceptIndex) {
            this.menuGroups.forEach((group) => {
                group.items.forEach((item, index) => {
                    if (item["$isChildrenVisible"] && index !== exceptIndex) {
                        item["$isChildrenVisible"] = false;
                    }
                });
            });
        },
    },
};
</script>
