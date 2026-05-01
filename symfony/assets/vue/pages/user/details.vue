<script setup>
import {computed, ref} from 'vue'
import VueUserEdit from "../../components/User/Edit.vue";
//data passed from symfony as prop to use
const props = defineProps({
    userDetailsData: {
        type: String,
        required: true,
    }
});

const show = ref(false);

//use computed so data passed can be reactive
const user = computed(() => JSON.parse(props.userDetailsData));



</script>

<template>
    <vue-user-edit/>
    <v-card
        class="mx-auto mt-16"
        max-width="344"
    >
        <v-img
            height="200px"
            src="https://cdn.vuetifyjs.com/images/cards/sunshine.jpg"
            cover
        ></v-img>

        <v-card-title>
            {{ user.name }}
        </v-card-title>

        <v-card-subtitle>
            {{ user.email }}
        </v-card-subtitle>

        <v-card-actions>
            <v-btn
                color="orange-lighten-2"
                text="Skills"
            ></v-btn>

            <v-spacer></v-spacer>

            <v-btn
                :icon="show ? 'mdi-chevron-up' : 'mdi-chevron-down'"
                @click="show = !show"
            ></v-btn>
        </v-card-actions>

        <v-expand-transition>
            <div v-show="show">
                <v-divider></v-divider>

                <v-card-text>
                    <ul>
                        <li v-for="(skill, index) in user.skills" :key="index">
                            {{ skill }}
                        </li>
                    </ul>
                </v-card-text>
            </div>
        </v-expand-transition>
    </v-card>
</template>
