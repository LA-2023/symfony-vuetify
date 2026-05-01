<script lang="ts" setup>
import {onMounted, ref} from "vue";
import {useTheme} from "vuetify";

const themeInstance = useTheme(); // Vuetify composable to manage global themes
const renderDrawer = ref<boolean>(false);
const drawer = ref<boolean>(false); // Controls navigation drawer visibility

// Retrieve theme preference from localStorage or default to "dark"
const themePreference = ref<string>(localStorage.getItem('theme') || 'dark');

// Set initial drawer visibility on mounted
onMounted(() => {
    renderDrawer.value = true;

    // Set the stored theme on load
    setTheme(themePreference.value);
});

// Set Theme (and save to localStorage for persistence)
const setTheme = (value = "dark") => {
    themeInstance.change(value); // Set Vuetify theme
    themePreference.value = value;          // Update reactive theme preference
    localStorage.setItem('theme', value);   // Save to localStorage
};

// Toggle Theme
const toggleTheme = () => {
    const newTheme = themePreference.value === "dark" ? "light" : "dark";
    setTheme(newTheme);
};

// Layout title
const title = "Library";

// Navigation links
const navigationLinks = [
    {text: "Home", icon: "mdi-home", link: "/"},
    {text: "Books", icon: "mdi-book", link: "/books"},
    {text: "Music", icon: "mdi-music", link: "/music"},
    {text: "Videos", icon: "mdi-movie", link: "/videos"},
];

// Footer icons
const footerIcons = ["mdi-facebook", "mdi-twitter", "mdi-linkedin", "mdi-instagram"];
</script>

<template>
    <v-app>
        <v-app-bar color="black" absolute>
            <template #prepend>

            </template>
            <v-app-bar-nav-icon @click.stop="drawer = !drawer"></v-app-bar-nav-icon>
            <v-toolbar-title>{{ title }}</v-toolbar-title>
            <template #append>
                <v-btn
                    class="mr-5"
                    icon="mdi-theme-light-dark"
                    @click="toggleTheme"
                />
            </template>
        </v-app-bar>

        <v-navigation-drawer
            v-if="renderDrawer"
            v-model="drawer"
            disable-resize-watcher
        >
            <v-list>
                <v-list-item
                    v-for="(item, i) in navigationLinks"
                    :key="i"
                    :title="item.text"
                    :prepend-icon="item.icon"
                >
                </v-list-item>
            </v-list>
        </v-navigation-drawer>

        <v-main>
            <slot/>
        </v-main>

        <v-footer

            class="d-flex align-center v-footer"
        >
            <v-row justify="center" no-gutters>
                <v-btn
                    v-for="icon in footerIcons"
                    :key="icon"
                    class="mx-4"
                    variant="flat"
                >
                    <v-icon>{{ icon }}</v-icon>
                </v-btn>
                <v-col class="text-center primary--text" cols="12">
                    © {{ new Date().getFullYear() }}
                </v-col>
            </v-row>
        </v-footer>

    </v-app>
</template>
<style scoped>
.v-footer {
    min-height: 35px; /* Set a minimum height for the footer */
    max-height: 100px;
    height: 40px; /* Ensure it grows with its content */
    padding: 8px; /* Add some spacing for a clean look */
    box-sizing: border-box; /* Ensure padding is respected */
}
</style>
