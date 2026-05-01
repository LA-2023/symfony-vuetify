<template>
    <DefaultLayout>
        <slot>
            <div class="text-muted text-center p-4">
                Default fallback content from App.vue
            </div>
        </slot>
    </DefaultLayout>
</template>


<script setup lang="ts">
import DefaultLayout from './layout/default.vue'
</script>
