<script setup>
import { Head } from '@inertiajs/vue3'
import StoreLayout from '@/Layouts/StoreLayout.vue'
import ProductCard from '@/Components/store/ProductCard.vue'
import StoreSection from '@/Components/store/StoreSection.vue'

defineProps({
    products: {
        type: Array,
        default: () => [],
    },
})
</script>

<template>
    <Head title="Products" />

    <StoreLayout>
        <StoreSection
            eyebrow="Catalogue"
            title="All active products"
            description="This catalogue view only renders products currently returned by the application."
        >
            <div v-if="products.length" class="grid gap-6 sm:grid-cols-2 xl:grid-cols-3">
                <div v-for="product in products" :key="product.id">
                    <ProductCard :product="product" />
                </div>
            </div>

            <div v-else class="store-surface p-10 text-center">
                <h3 class="text-2xl font-bold text-[#dee4e1]">No products available</h3>
                <p class="mt-3 text-sm leading-7 text-[#879391]">
                    Add active products in the admin area and they will appear here.
                </p>
            </div>
        </StoreSection>
    </StoreLayout>
</template>
