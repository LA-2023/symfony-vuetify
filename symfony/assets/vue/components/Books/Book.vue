<script lang="ts" setup>
import {ref} from 'vue';
import {FormAction} from "../../types/form";
// Book Interface
interface Book {
    id: string,
    title: string,
    author: string,
    description: string,
    coverUrl: string
}

//books array will be passed down from componento
const booksArray = defineProps<{ books: Book[] }>();
const show = ref<boolean>(false);

//define an emit
const emit = defineEmits(['showBookDialog']);

//will emit showBookDialog passing formAction, and book data
const showBookDialog = (formAction: FormAction, book: Book) => emit('showBookDialog', formAction, book);
</script>
<template>

    <div class="d-flex justify-center align-center h-100 mt-100 flex-wrap w-100">

        <v-card
            v-for="book in booksArray.books"
            class="mr-10 ml-10 mb-16"
            width="300"
            custom-margin
        >
            <v-img
                height="420px"
                :src="book.coverUrl"
                cover
            ></v-img>

            <v-card-title>
                {{ book.title }}
            </v-card-title>

            <v-card-subtitle>
                {{ book.author }}
            </v-card-subtitle>

            <v-card-actions>

                <v-spacer></v-spacer>

                <v-btn
                    class="float-right"
                    :icon="show ?'mdi-chevron-up':'mdi-chevron-down'"
                    flat
                    @click="show = !show"
                ></v-btn>

                <!--edit and delete icons to trigger a dialog-->
                <v-spacer></v-spacer>
                <v-btn
                    :icon="'mdi-pencil'"
                    @click="showBookDialog(FormAction.Edit, book)"
                ></v-btn>
                <v-btn
                    :icon="'mdi-delete'"
                    @click="showBookDialog(FormAction.Delete, book)"
                ></v-btn>
            </v-card-actions>

            <v-expand-transition>
                <div v-show="show">
                    <v-divider></v-divider>
                    <v-card-text>
                        {{ book.description }}
                    </v-card-text>
                </div>
            </v-expand-transition>

        </v-card>
    </div>
</template>
<style scoped>
.custom-margin {
    margin-top: 200px; /* Adjust as needed */
}
</style>
