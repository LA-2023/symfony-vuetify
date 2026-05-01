<script setup lang="ts">
import { shallowRef } from 'vue'

const dialog = shallowRef(false)

interface ActivatorSlotProps {
    props: Record<string, unknown>
}
</script>
<template>
    <div class="pa-4 text-center">
        <v-dialog
            v-model="dialog"
            max-width="600"
        >
            <template v-slot:activator="{ props: activatorProps }: ActivatorSlotProps">
                <v-btn
                    class="text-none font-weight-regular"
                    prepend-icon="mdi-account"
                    text="Edit Profile"
                    variant="tonal"
                    v-bind="activatorProps"
                ></v-btn>
            </template>

            <v-card
                prepend-icon="mdi-account"
                title="Edit User Details"
            >
                <v-card-text>
                    <v-col dense>
                        <v-row
                            cols="12"
                            md="4"
                            sm="6"
                        >
                            <v-text-field
                                label="First name*"
                                required
                            ></v-text-field>
                        </v-row>

                        <v-row
                            cols="12"
                            md="4"
                            sm="6"
                        >
                            <v-text-field
                                label="Last name*"
                                persistent-hint
                                required
                            ></v-text-field>
                        </v-row>

                        <v-row
                            cols="16"
                            md="4"
                            sm="6"
                        >
                            <v-text-field
                                label="Email*"
                                required
                            ></v-text-field>
                        </v-row>


                        <v-row
                            cols="12"
                            sm="6"
                        >
                            <v-autocomplete
                                :items="['Symfony', 'Messenger', 'JavaScript', 'Bootstrap', 'Api',  'GraphQL', 'SQL', 'Vue', 'Vuetify', 'RabbiMQ', 'TypeScript', 'Java', 'Python', 'AI', 'Kotlin']"
                                label="Skills"
                                auto-select-first
                                multiple
                            ></v-autocomplete>
                        </v-row>
                    </v-col>

                    <small class="text-caption text-medium-emphasis">*indicates required field</small>
                </v-card-text>

                <v-divider></v-divider>

                <v-card-actions>
                    <v-spacer></v-spacer>

                    <v-btn
                        text="Close"
                        variant="plain"
                        @click="dialog = false"
                    ></v-btn>

                    <v-btn
                        color="primary"
                        text="Save"
                        variant="tonal"
                        @click="dialog = false"
                    ></v-btn>
                </v-card-actions>
            </v-card>
        </v-dialog>
    </div>
</template>
