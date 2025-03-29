import { createApp } from 'vue';
import { createPinia } from 'pinia';
import router from './router';
import App from './App.vue';
import faIcon from './_icon';
import clickOutside from './directives/clickOutside';
import common from './mixins/common';

createApp(App)
    .directive('clickOutside', clickOutside)
    .use(createPinia())
    .use(router)
    .component('fa', faIcon)
    .mixin(common)
    .mount('#app');