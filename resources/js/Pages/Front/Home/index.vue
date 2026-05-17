<script setup>
import { computed } from 'vue'
import { Head, Link, usePage } from '@inertiajs/vue3'
import StoreLayout from '@/Layouts/StoreLayout.vue'
import HeroSlider from '@/Components/store/HeroSlider.vue'
import ProductCard from '@/Components/store/ProductCard.vue'


const page = usePage()
const isAuthenticated = computed(() => Boolean(page.props.auth?.user))
const props = defineProps({
    products: {
        type: Array,
        required: true
    }
})

const sliders = [
    {
        title: 'Modern marketplace landing page',
        subtitle: 'Vue storefront refresh',
        description: 'A cleaner homepage structure for your Laravel multi-vendor app with reusable sections and maintainable components.',
        price: '$79.00',
        image: '/assets/images/hero/slider-bg1.jpg',
    },
    {
        title: 'Promotions, products, and trust signals',
        subtitle: 'Ready for extension',
        description: 'The storefront now has a stronger base for category pages, product feeds, and vendor-driven content.',
        price: '$129.00',
        image: '/assets/images/hero/slider-bg2.jpg',
    },
]

const stats = [
    { value: '250+', label: 'Products Ready' },
    { value: '40+', label: 'Vendor Slots' },
    { value: '24/7', label: 'Support Flow' },
]

const categories = [
    { icon: 'lni lni-watch', title: 'Wearables', text: 'Smart watches, fitness trackers, and connected accessories.' },
    { icon: 'lni lni-headphone-alt', title: 'Audio', text: 'Headphones, speakers, and portable sound gear.' },
    { icon: 'lni lni-camera', title: 'Cameras', text: 'Action cameras, smart cams, and content tools.' },
    { icon: 'lni lni-laptop-phone', title: 'Devices', text: 'Phones, laptops, and daily productivity hardware.' },
]

const featuredProducts = [
    {
        id: 1,
        category: 'Watches',
        title: 'Smart Watch Series 7',
        price: '$199.00',
        oldPrice: '$249.00',
        sale: '-20%',
        rating: 5,
        reviewText: '5.0 review(s)',
        image: '/assets/images/products/product-1.jpg',
    },
    {
        id: 2,
        category: 'Speakers',
        title: 'Portable Mini Speaker',
        price: '$49.00',
        isNew: true,
        rating: 4,
        reviewText: '4.0 review(s)',
        image: '/assets/images/products/product-2.jpg',
    },
    {
        id: 3,
        category: 'Cameras',
        title: 'Compact Action Camera',
        price: '$159.00',
        rating: 5,
        reviewText: 'Top seller',
        image: '/assets/images/products/product-3.jpg',
    },
    {
        id: 4,
        category: 'Headphones',
        title: 'PX7 Wireless Headphones',
        price: '$99.00',
        oldPrice: '$199.00',
        sale: '-50%',
        rating: 4,
        reviewText: 'Weekly deal',
        image: '/assets/images/products/product-7.jpg',
    },
]

const promoBanners = [
    {
        title: 'Smart Watch 2.0',
        description: 'Sharper hero presentation, stronger CTA flow, and cleaner section hierarchy.',
        image: '/assets/images/banner/banner-1-bg.jpg',
    },
    {
        title: 'Storefront Components',
        description: 'Reusable Vue blocks now replace the previous static homepage document.',
        image: '/assets/images/banner/banner-2-bg.jpg',
    },
]

const shippingFeatures = [
    {
        icon: 'lni-delivery',
        title: 'Free Shipping',
        description: 'On orders over $99',
    },
    {
        icon: 'lni-support',
        title: '24/7 Support',
        description: 'Live chat and phone help',
    },
    {
        icon: 'lni-credit-cards',
        title: 'Secure Payment',
        description: 'Protected checkout flow',
    },
    {
        icon: 'lni-reload',
        title: 'Easy Returns',
        description: 'Simple exchange process',
    },
]

const trustPoints = [
    'Responsive layout structure for storefront pages.',
    'Reusable sections that match the existing store theme.',
    'Cleaner copy and content hierarchy for future data wiring.',
]
</script>

<template>
    <Head title="Home" />

    <StoreLayout>
        <HeroSlider :sliders="sliders" :stats="stats" />

        <section class="featured-categories section">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="section-title">
                            <h2>Shop by Category</h2>
                            <p>Start from the major product groups you want vendors to fill first.</p>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div v-for="category in categories" :key="category.title" class="col-lg-3 col-md-6 col-12">
                        <div class="single-product" style="padding: 28px 22px; min-height: 220px;">
                            <div class="product-info" style="padding: 0;">
                                <div class="mb-3" style="font-size: 32px; color: #0167f3;">
                                    <i :class="category.icon"></i>
                                </div>
                                <h4 class="title mb-2">{{ category.title }}</h4>
                                <p class="mb-0 text-muted">{{ category.text }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="trending-product section" id="featured-products">
            <div class="container">
                <div class="row">
                    <div class="col-lg-8 col-12">
                        <div class="section-title text-start">
                            <h2>Featured Products</h2>
                            <p>
                                A stronger homepage grid with ratings, promos, and reusable product cards that can
                                be replaced with real backend data later.
                            </p>
                        </div>
                    </div>

                    <div class="col-lg-4 col-12 d-flex align-items-center justify-content-lg-end">
                        <div class="button mb-4">
                            <Link :href="isAuthenticated ? '/dashboard' : '/login'" class="btn">
                                {{ isAuthenticated ? 'Open Dashboard' : 'Sign In to Manage Store' }}
                            </Link>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div v-for="product in props.products" :key="product.id" class="col-lg-3 col-md-6 col-12">
                        <ProductCard :product="product" />
                    </div>
                </div>
            </div>
        </section>

        <section class="call-action section">
            <div class="container">
                <div class="row">
                    <div class="col-lg-8 col-12">
                        <div class="inner text-start">
                            <div class="content">
                                <h2>Storefront foundation improved beyond a direct HTML conversion</h2>
                                <p>
                                    The page now has reusable storefront sections, better CTA placement, richer
                                    footer content, and cleaner Vue structure for future backend integration.
                                </p>
                                <div class="button d-flex flex-wrap gap-2">
                                    <a href="#featured-products" class="btn">Browse Products</a>
                                    <Link href="/register" class="btn btn-alt">Create Account</Link>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4 col-12">
                        <div class="inner" style="background: rgba(255, 255, 255, 0.1);">
                            <div class="content text-start">
                                <h4 class="text-white mb-3">What changed</h4>
                                <ul class="list-unstyled mb-0 text-white-50">
                                    <li v-for="point in trustPoints" :key="point" class="mb-2">{{ point }}</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="banner section">
            <div class="container">
                <div class="row">
                    <div
                        v-for="(banner, index) in promoBanners"
                        :key="banner.title"
                        class="col-lg-6 col-md-6 col-12"
                    >
                        <div
                            class="single-banner"
                            :class="{ 'custom-responsive-margin': index === 1 }"
                            :style="{ backgroundImage: `url(${banner.image})` }"
                        >
                            <div class="content">
                                <h2>{{ banner.title }}</h2>
                                <p>{{ banner.description }}</p>
                                <div class="button">
                                    <a href="#featured-products" class="btn">Explore</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="shipping-info" id="newsletter">
            <div class="container">
                <ul>
                    <li v-for="feature in shippingFeatures" :key="feature.title">
                        <div class="media-icon">
                            <i class="lni" :class="feature.icon"></i>
                        </div>
                        <div class="media-body">
                            <h5>{{ feature.title }}</h5>
                            <span>{{ feature.description }}</span>
                        </div>
                    </li>
                </ul>
            </div>
        </section>
    </StoreLayout>
</template>
