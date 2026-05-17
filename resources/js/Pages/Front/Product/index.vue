<script setup>
import { Head } from '@inertiajs/vue3'
import StoreLayout from '@/Layouts/StoreLayout.vue'
import ProductCard from '@/Components/store/ProductCard.vue'

defineProps({
    products: Array
})
</script>

<template>
    <Head title="Products" />

    <StoreLayout>
        <section class="section">
            <div class="container">
                <div class="section-title">
                    <h2>Products</h2>
                    <p>Product listing page placeholder.</p>
                </div>
                <div class="row">
                    <div class="col-lg-4 col-md-6 col-12" v-for="product in products" :key="product.id">
                        <ProductCard :product="product" />
                    </div>
                </div>  
            </div>
        </section>
    </StoreLayout>
</template>
