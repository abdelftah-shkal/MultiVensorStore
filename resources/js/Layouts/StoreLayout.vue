<script setup>
import Header from '@/Components/store/Header.vue'
import Footer from '@/Components/store/Footer.vue'
import '../../../public/assets/css/bootstrap.min.css'
import '../../../public/assets/css/LineIcons.3.0.css'
import '../../../public/assets/css/tiny-slider.css'
import '../../../public/assets/css/glightbox.min.css'
import '../../../public/assets/css/main.css'
</script>

<template>
    <div>
        <Header />

        <main>
            <slot />
        </main>

        <Footer />
    </div>
</template>
