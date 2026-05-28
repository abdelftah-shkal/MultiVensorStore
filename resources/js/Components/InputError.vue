<script setup>
defineProps({
    message: {
        type: String,
    },
});
</script>

<template>
    <div v-show="message">
        <p class="text-sm text-red-600" aria-live="polite">
            {{ message }}
        </p>
    </div>
</template>
