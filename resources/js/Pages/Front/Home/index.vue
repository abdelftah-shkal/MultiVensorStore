<script setup>
import { computed } from 'vue'
import { Head, usePage } from '@inertiajs/vue3'
import StoreLayout from '@/Layouts/StoreLayout.vue'
import ProductCard from '@/Components/store/ProductCard.vue'
import StoreButton from '@/Components/store/StoreButton.vue'
import StoreSection from '@/Components/store/StoreSection.vue'

const page = usePage()
const isAuthenticated = computed(() => Boolean(page.props.auth?.user))

const props = defineProps({
    products: {
        type: Array,
        required: true,
    },
    categories: {
        type: Array,
        default: () => [],
    },
    stats: {
        type: Object,
        default: () => ({}),
    },
})

const statCards = computed(() => [
    { label: 'Active products', value: props.stats.products ?? 0 },
    { label: 'Active categories', value: props.stats.categories ?? 0 },
    { label: 'Featured now', value: props.stats.featured ?? 0 },
])
</script>

<template>
    <Head title="Home" />

    <StoreLayout>
        <section class="store-container pb-10 pt-8 sm:pb-14 sm:pt-10">
            <div class="store-hero overflow-hidden rounded-[36px] px-6 py-10 sm:px-10 sm:py-14">
                <div class="grid items-center gap-10 lg:grid-cols-[1.15fr_0.85fr]">
                    <div class="space-y-6">
                        <span class="store-eyebrow">Marketplace</span>

                        <div class="max-w-3xl space-y-4">
                            <h1 class="text-4xl font-bold tracking-tight text-[#dee4e1] sm:text-5xl lg:text-6xl">
                                Premium multi-vendor shopping with a unified dark glass experience.
                            </h1>
                            <p class="max-w-2xl text-base leading-7 text-[#879391] sm:text-lg">
                                Browse the current catalog, explore available categories, and manage the same marketplace through a matching admin interface.
                            </p>
                        </div>

                        <div class="flex flex-wrap gap-3">
                            <StoreButton :href="route('products.index')" variant="primary">
                                Browse products
                            </StoreButton>
                            <StoreButton :href="isAuthenticated ? route('dashboard.admins.index') : '/register'" variant="ghost">
                                {{ isAuthenticated ? 'Open admin area' : 'Create account' }}
                            </StoreButton>
                        </div>
                    </div>

                    <div class="grid gap-4">
                        <div
                            v-for="stat in statCards"
                            :key="stat.label"
                            class="store-surface p-5"
                        >
                            <p class="text-xs font-semibold uppercase tracking-[0.22em] text-[#879391]">{{ stat.label }}</p>
                            <p class="mt-3 text-3xl font-bold text-[#dee4e1]">{{ stat.value }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <StoreSection
            v-if="categories.length"
            eyebrow="Categories"
            title="Available categories"
            description="These categories are coming directly from the current database records."
            center
        >
            <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                <article
                    v-for="category in categories"
                    :key="category.id"
                    class="store-surface p-6"
                >
                    <div class="mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-[#6bd8cb]/12 text-lg font-bold text-[#89f5e7]">
                        {{ category.name?.charAt(0) || 'C' }}
                    </div>
                    <h3 class="text-xl font-bold text-[#dee4e1]">{{ category.name }}</h3>
                    <p class="mt-3 text-sm leading-7 text-[#879391]">
                        {{ category.description || 'No description provided for this category.' }}
                    </p>
                </article>
            </div>
        </StoreSection>

        <StoreSection
            eyebrow="Products"
            title="Current featured products"
            description="The grid below is populated with active products only."
        >
            <div v-if="props.products.length" class="grid gap-6 sm:grid-cols-2 xl:grid-cols-4">
                <div v-for="product in props.products" :key="product.id">
                    <ProductCard :product="product" />
                </div>
            </div>

            <div v-else class="store-surface p-10 text-center">
                <h3 class="text-2xl font-bold text-[#dee4e1]">No active products yet</h3>
                <p class="mt-3 text-sm leading-7 text-[#879391]">
                    Once products are marked active, they will appear here automatically.
                </p>
            </div>
        </StoreSection>
    </StoreLayout>
</template>
