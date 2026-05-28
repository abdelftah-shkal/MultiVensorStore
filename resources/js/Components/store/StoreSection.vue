<script setup>
defineProps({
    eyebrow: {
        type: String,
        default: '',
    },
    title: {
        type: String,
        default: '',
    },
    description: {
        type: String,
        default: '',
    },
    center: {
        type: Boolean,
        default: false,
    },
})
</script>

<template>
    <section class="store-page">
        <div class="store-container">
            <div
                v-if="eyebrow || title || description"
                :class="[
                    'mb-8 flex flex-col gap-3 sm:mb-10',
                    center ? 'items-center text-center' : '',
                ]"
            >
                <span v-if="eyebrow" class="store-eyebrow">{{ eyebrow }}</span>
                <h2 v-if="title" class="store-title">{{ title }}</h2>
                <p v-if="description" class="store-copy max-w-2xl">{{ description }}</p>
            </div>

            <slot />
        </div>
    </section>
</template>
