<script setup>
import { Link } from '@inertiajs/vue3'
defineProps({
    product: {
        type: Object,
        required: true,
    },
})
</script>

<template>
    <div class="single-product">
        <div class="product-image">
            <img :src="product.image_url" :alt="product.name">
           
            <span v-if="product.sale" class="sale-tag">
                {{ product.sale }}
            </span>

            <span v-if="product.isNew" class="new-tag">New</span>

            <div class="button">
                <button type="button" class="btn">
                    <i class="lni lni-cart"></i>
                    Add To Cart
                </button>
            </div>
        </div>

        <div class="product-info">
            <span class="category">{{ product.category.name }}</span>

            <h4 class="title line-clamp-1">{{ product.name }}</h4>
            <Link :href="route('products.show', product.slug)">
                View Details
            </Link>

            <ul class="review">
                <li v-for="star in 5" :key="star">
                    <i :class="star <= (product.rating ?? 5) ? 'lni lni-star-filled' : 'lni lni-star'"></i>
                </li>
                <li>
                    <span>{{ product.reviewText ?? 'Top rated' }}</span>
                </li>
            </ul>

            <div class="price">
                <span>{{ product.price }}</span>
                <span v-if="product.compare_price" class="discount-price">
                    {{ product.compare_price }}
                </span>
            </div>
        </div>
    </div>
</template>

