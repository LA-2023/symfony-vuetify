<script lang="ts" setup>
import {ref, watch} from 'vue';
import axios from 'axios';
import {FormAction} from '../../types/form';

interface Book {
    id: string;
    title: string;
    author: string;
    description: string;
    coverUrl: string;
}

// Props
const props = defineProps<{
    action: FormAction;
    bookData: Book;
    showDialog: boolean;
}>();

// Emit event to parent component
const emit = defineEmits<{
    (event: 'update:showDialog', value: boolean): void; // For showDialog updates
    (event: 'actionSuccess'): void; // For notifying parent of a successful action
}>();


// State
const errorMessage = ref<string | null>(null);
const loading = ref<boolean>(false);
const action = ref<FormAction>(props.action); // Initialize action from props

// Watch for changes in props to keep state in sync
watch(
    () => props.action,
    (newValue) => {
        action.value = newValue;
    }
);

// Close the dialog (emit the event to parent)
const closeDialog = () => {
    emit('update:showDialog', false); // Emit showDialog update as false
};

// Form submission handler
const submitForm = async () => {
    console.log('Submitting form for:', props.bookData);
    let response;
    // Add form submission logic here
    try {
        loading.value = true;

        switch (action.value) {
            case FormAction.Create:
                response = await axios.post('api/books/create', {
                    title: props.bookData.title,
                    author: props.bookData.author,
                    description: props.bookData.description,
                    coverUrl: props.bookData.coverUrl,
                });

                break;
            case FormAction.Edit:
                response = await axios.put(`api/books/${props.bookData.id}/update`, {
                    title: props.bookData.title,
                    author: props.bookData.author,
                    description: props.bookData.description,
                    coverUrl: props.bookData.coverUrl,
                });
                break;
            case FormAction.Delete:
                response = await axios.delete(`api/books/${props.bookData.id}/delete`);
                console.log('Book deleted:', response.data);
                break;
            default:
            // throw new Error('Unknown action');
        }

        // Emit 'actionSuccess' event to the parent to refetch books
        emit('actionSuccess');


        // Simulate success, then close dialog
        loading.value = false;
        closeDialog();
    } catch (error) {
        // Handle errors
        errorMessage.value = 'An error occurred while processing your request.';
        console.error(error);
        loading.value = false;
    }
};
</script>

<template>
    <div class="pa-4 text-center float-end">
        <!-- Display the loading state -->
        <div v-if="loading">Loading...</div>

        <!-- Display error messages -->
        <div v-if="errorMessage" class="error-message">{{ errorMessage }}</div>

        <!-- Dialog -->
        <v-dialog
            v-model="props.showDialog"
            max-width="720"
        >

            <!-- Create & Edit Dialog -->
            <v-card
                v-if="action !== FormAction.Delete"
                prepend-icon="mdi-book-outline"
                :title="action === FormAction.Create ? 'Add Book' : 'Edit Book'"
                class="bg-grey-darken-4"
            >
                <v-card-text>
                    <v-row dense>
                        <v-col cols="10">
                            <v-text-field
                                v-model="props.bookData.title"
                                label="Title*"
                                required
                            />
                        </v-col>

                        <v-col cols="10">
                            <v-text-field
                                v-model="props.bookData.author"
                                hint="Add an Author"
                                label="Author*"
                                required
                            />
                        </v-col>
                        <v-col cols="10">
                            <v-textarea
                                v-model="props.bookData.description"
                                hint="Add a Description"
                                label="Description"
                            />
                        </v-col>
                        <v-col cols="10">
                            <v-text-field
                                v-model="props.bookData.coverUrl"
                                hint="Add a cover url"
                                label="Cover Location"
                            />
                        </v-col>
                    </v-row>
                </v-card-text>

                <v-divider/>

                <v-card-actions>
                    <v-spacer/>
                    <v-btn text variant="tonal" @click="closeDialog">Close</v-btn>
                    <v-btn
                        color="white"
                        text
                        variant="tonal"
                        @click="submitForm"
                    >
                        Save
                    </v-btn>
                </v-card-actions>
            </v-card>

            <!-- Delete Dialog -->
            <v-card
                v-else
                prepend-icon="mdi-book-outline"
                title="Delete Book"
                class="bg-grey-darken-4 pt-2 pb-2"
            >
                <v-card-text class="pt-2 mb-5">
                    Delete "{{ props.bookData.title }}" By: {{ props.bookData.author }}?
                </v-card-text>

                <v-divider/>

                <v-card-actions>
                    <v-spacer/>
                    <v-btn text variant="tonal" @click="closeDialog">Cancel</v-btn>
                    <v-btn
                        color="white"
                        text
                        variant="tonal"
                        @click="submitForm"
                    >
                        Confirm
                    </v-btn>
                </v-card-actions>
            </v-card>
        </v-dialog>
    </div>
</template>
