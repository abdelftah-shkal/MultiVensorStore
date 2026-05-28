<script setup>
import { computed } from 'vue'
import { Head } from '@inertiajs/vue3'
import StoreLayout from '@/Layouts/StoreLayout.vue'
import StoreButton from '@/Components/store/StoreButton.vue'
import StoreSection from '@/Components/store/StoreSection.vue'

const props = defineProps({
    product: {
        type: Object,
        required: true,
    },
})

const rating = computed(() => Number(props.product.rating ?? 0))
</script>

<template>
    <Head :title="product.name" />

    <StoreLayout>
        <StoreSection
            eyebrow="Product detail"
            :title="product.name"
            :description="product.category?.name || 'No category assigned'"
        >
            <div class="grid gap-8 lg:grid-cols-[0.95fr_1.05fr]">
                <div class="store-surface overflow-hidden p-4">
                    <img
                        :src="product.image_url"
                        :alt="product.name"
                        width="720"
                        height="420"
                        class="h-full min-h-[420px] w-full rounded-[26px] object-cover"
                    >
                </div>

                <div class="store-surface p-7">
                    <div class="flex flex-wrap items-center gap-3">
                        <span class="store-eyebrow">{{ product.category?.name || 'Uncategorized' }}</span>
                        <span v-if="product.sale" class="store-badge">{{ product.sale }}</span>
                    </div>

                    <div v-if="rating > 0" class="mt-6 flex items-center gap-1 text-[#ffb95f]">
                        <span v-for="star in 5" :key="star">{{ star <= rating ? '★' : '☆' }}</span>
                    </div>

                    <p class="mt-6 text-3xl font-bold text-[#dee4e1]">{{ product.price }}</p>
                    <p v-if="product.compare_price" class="mt-2 text-sm text-[#879391] line-through">
                        {{ product.compare_price }}
                    </p>

                    <div class="mt-6 space-y-3 text-sm leading-7 text-[#879391]">
                        <p v-if="product.description">{{ product.description }}</p>
                        <p v-else>No description has been added for this product yet.</p>
                        <p v-if="product.stock !== undefined && product.stock !== null">Stock: {{ product.stock }}</p>
                    </div>

                    <div class="mt-8 flex flex-wrap gap-3">
                        <StoreButton href="/cart">Go to cart</StoreButton>
                        <StoreButton :href="route('products.index')" variant="ghost">Back to products</StoreButton>
                    </div>
                </div>
            </div>
        </StoreSection>
    </StoreLayout>
</template>
