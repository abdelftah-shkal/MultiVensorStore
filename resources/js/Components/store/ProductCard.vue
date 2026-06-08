<script setup>
import { computed } from 'vue'
import { Link, useForm } from '@inertiajs/vue3'
import StoreButton from '@/Components/store/StoreButton.vue'

const props = defineProps({
    product: {
        type: Object,
        required: true,
    },
})

const form = useForm({
    product_id: null,
    quantity: 1,
})

const productCategory = computed(() => props.product.category?.name ?? 'Featured Product')
const productPrice = computed(() => props.product.price ?? '$0.00')
const comparePrice = computed(() => props.product.compare_price ?? null)
const displayRating = computed(() => Number(props.product.rating ?? 5))
const reviewLabel = computed(() => props.product.reviewText ?? 'Top rated choice')

const addToCart = (productId) => {
    form.product_id = productId
    form.post(route('cart.store'), {
        preserveScroll: true,
    })
}
</script>

<template>
    <article class="store-surface-strong store-shadow-lift overflow-hidden p-4 sm:p-5">
        <div class="relative overflow-hidden rounded-[24px] bg-[#171d1c]">
            <img
                :src="product.image_url"
                :alt="product.name"
                width="320"
                height="256"
                loading="lazy"
                class="h-64 w-full object-cover"
            >

            <div class="absolute left-4 top-4 flex flex-wrap gap-2">
                <span v-if="product.sale" class="store-badge">
                    {{ product.sale }}
                </span>
                <span
                    v-if="product.isNew"
                    class="inline-flex items-center rounded-full bg-[#6bd8cb]/12 px-3 py-1 text-xs font-semibold text-[#89f5e7]"
                >
                    New
                </span>
            </div>
        </div>

        <div class="space-y-4 px-1 pt-5">
            <div class="flex items-center justify-between gap-3">
                <span class="store-eyebrow">{{ productCategory }}</span>
                <span class="text-sm font-semibold truncate text-[#879391]">{{ reviewLabel }}</span>
            </div>

            <div class="space-y-2">
                <Link :href="route('products.show', product.slug)" class="block truncate text-xl font-bold text-[#dee4e1]">
                    {{ product.name }}
                </Link>

                <div class="flex items-center gap-1 text-[#ffb95f]">
                    <span v-for="star in 5" :key="star">{{ star <= displayRating ? '★' : '☆' }}</span>
                </div>
            </div>

            <div class="flex items-end justify-between gap-4">
                <div class="space-y-1">
                    <p class="text-2xl font-bold text-[#dee4e1]">{{ productPrice }}</p>
                    <p v-if="comparePrice" class="text-sm text-[#879391] line-through">{{ comparePrice }}</p>
                </div>

                <StoreButton
                    :disabled="form.processing"
                    type="button"
                    @click="addToCart(product.id)"
                >
                    {{ form.processing && form.product_id === product.id ? 'Adding…' : 'Add to Cart' }}
                </StoreButton>
            </div>
        </div>
    </article>
</template>
