<script setup>
import { Head } from '@inertiajs/vue3'
import StoreLayout from '@/Layouts/StoreLayout.vue'
import ProductCard from '@/Components/store/ProductCard.vue'
defineProps({
    product: Object
})

</script>

<template>
    <Head title="Product Details" />

    <StoreLayout>
        <section class="section">
            <div class="container">
                <ProductCard :product="product" />
            </div>
        </section>
    </StoreLayout>
</template>
