<script setup>
import Header from '@/Components/store/Header.vue'
import Footer from '@/Components/store/Footer.vue'
</script>

<template>
    <div class="store-shell">
        <a
            href="#main-content"
            class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:rounded-full focus:bg-white focus:px-4 focus:py-2 focus:text-sm focus:font-semibold focus:text-gray-900"
        >
            Skip to main content
        </a>

        <Header />

        <main id="main-content">
            <slot />
        </main>

        <Footer />
    </div>
</template>
