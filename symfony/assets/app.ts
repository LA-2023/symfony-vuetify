import * as Vue from 'vue';

import vuetify from './vue/plugins/vuetify'

import App from './vue/App.vue';
import UserSettings from './vue/pages/user/settings.vue';
import UserDetails from './vue/pages/user/details.vue';
import LibraryBooks from './vue/pages//books/index.vue';

const app = Vue.createApp({});
app.use(vuetify);
app.component('vue-app', App);
app.component('vue-user-settings', UserSettings);
app.component('vue-user-details', UserDetails);
app.component('library-books', LibraryBooks);
app.mount('#app');
