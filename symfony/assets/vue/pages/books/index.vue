<script lang="ts" setup>
import {ref} from 'vue';
import axios from 'axios';
import LibraryBooks from '../../components/Books/Book.vue';
import LibraryBooksDialog from '../../components/Books/Dialog.vue';
import LibraryBooksNotification from '../../components/Books/Notification.vue';
import {FormAction} from "../../types/form";

// data passed from symfony as a prop.
// @see templates/vue/books/index.vue
const props = defineProps({
    booksData: {
        type: String,
        required: true,
    }
});
const showDialog = ref(false)
const action = ref<FormAction>();
const showAlert = ref<boolean>(false); // Visibility for alert
const alertMessage = ref<string>(""); // The notification message
action.value = FormAction.Create;

interface Book {
    id: string,
    title: string,
    author: string,
    description: string,
    coverUrl: string
}


// use the data passed down make it reactive by using computed()
const books = ref<Book[]>(JSON.parse(props.booksData));

// Use bookData to store the submitted data from a form
const bookData = ref<Book>({
    id: '',
    author: '',
    title: '',
    description: '',
    coverUrl: ''
});

// will display a dialog form
const showBookDialog = (formAction: FormAction, book?: Book): void => {
    //if the action intended is edit or delete
    //update the bookData and pass it down to the Dialog Form
    bookData.value.id = book?.id ?? '';
    bookData.value.author = book?.author ?? '';
    bookData.value.title = book?.title ?? '';
    bookData.value.description = book?.description ?? '';
    bookData.value.coverUrl = book?.coverUrl ?? '';

    action.value = formAction;
    showDialog.value = true;

}

// re-fetch updated list of books asynchronously from the backend
const fetchBooks = async (): Promise<void> => {
    try {
        const response = await axios.get('api/books'); // Replace this with the correct API endpoint
        alertMessage.value = `Book library was updated`;
        showAlert.value = true; // Show notification
        books.value = response.data;
    } catch (error) {
        console.error('Failed to fetch books:', error);
    }
};

const handleAlertUpdate = (value: boolean): void => {
    showAlert.value = value;
};
</script>
<template>
    <v-container>
        <!--simple button to trigger dialog form with create action-->
        <v-btn
            class="text-none font-weight-regular bg-grey-darken-4 float-right mb-8"
            prepend-icon="mdi-book"
            text="Add New Book"
            variant="tonal"
            @click="showBookDialog(FormAction.Create)"
        ></v-btn>

        <!--dialog form to create, edit or delete-->
        <library-books-dialog
            v-model:show-dialog="showDialog"
            v-model:book-data="bookData"
            :action="action"
            @actionSuccess="fetchBooks"
        >

        </library-books-dialog>
        <library-books-notification
            :alert="showAlert"
            :message="alertMessage"
            @update:alert="handleAlertUpdate"
        />

        <!-- component: list of books to display -->
        <library-books
            v-if="showBookDialog"
            v-model:show-dialog="showDialog"
            v-model:action="action"
            :books="books as Book[]"
            @show-book-dialog="showBookDialog"
        />

    </v-container>
</template>
