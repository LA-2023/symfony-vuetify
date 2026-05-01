<script setup lang="ts">
import { ref, watch} from "vue";

// Props to accept `alert` (boolean visibility) and `message`
const props = defineProps<{
    alert: boolean;
    message: string;
}>();

// Emits event to notify parent about visibility changes
const emit = defineEmits<{
    (e: 'update:alert', value: boolean): void
}>();

// Local visibility state for internal transitions
const isVisible = ref(props.alert);

// Watch for external `alert` prop changes and sync with local state
watch(
    () => props.alert,
    (newValue) => {
        isVisible.value = newValue; // Sync local state with prop

        // Automatically hide alert after 3 seconds
        if (newValue) {
            setTimeout(() => {
                isVisible.value = false; // Hide locally
                emit("update:alert", false); // Notify parent to hide alert
            }, 3000);
        }
    },
    { immediate: true } // Trigger immediately on component load
);

</script>

<template>
    <div v-if="isVisible" class="notification">
        <v-alert
            class="custom-alert"
            type="success"
            width="1200px"
            closable
            border="start"
            @click="emit('update:alert', false)"
        >
            {{ message }}
        </v-alert>
    </div>
</template>

<style scoped>
.notification {
    position: fixed;
    top: 90px;
    left: 50%;
    transform: translateX(-50%);
    z-index: 9999;
}

.custom-alert {
    background-color: #4caf50 !important;
    color: white;
}
</style>
