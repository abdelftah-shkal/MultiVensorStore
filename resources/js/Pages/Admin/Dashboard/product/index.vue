<template>
    <main class="p-8">
        <div class="mb-8 flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
            <div>
                <h2 class="text-2xl font-semibold text-gray-900">Products</h2>
                <p class="mt-1 text-sm text-gray-500">
                    Monitor catalog performance, review pricing, and keep product records organized.
                </p>
            </div>

            <div class="grid grid-cols-2 gap-3 sm:flex sm:items-center">
                <div class="rounded-lg border border-gray-200 bg-white px-4 py-3">
                    <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Pages</p>
                    <p class="mt-1 text-lg font-semibold text-gray-900">{{ productsMeta.last_page ?? 1 }}</p>
                </div>
                <div class="rounded-lg border border-gray-200 bg-white px-4 py-3">
                    <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Visible</p>
                    <p class="mt-1 text-lg font-semibold text-gray-900">{{ products.length }}</p>
                </div>
            </div>
        </div>

        <div class="mb-8 grid grid-cols-1 gap-6 md:grid-cols-3">
            <div class="rounded-lg border border-gray-200 bg-white p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Total Products</p>
                        <p class="mt-1 text-2xl font-semibold text-gray-900">
                            {{ productsMeta.total ?? products.length }}
                        </p>
                    </div>
                    <div class="flex h-12 w-12 items-center justify-center rounded-md bg-gray-100">
                        <svg class="h-6 w-6 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="rounded-lg border border-gray-200 bg-white p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Featured Products</p>
                        <p class="mt-1 text-2xl font-semibold text-gray-900">
                            {{ featuredProducts }}
                        </p>
                    </div>
                    <div class="flex h-12 w-12 items-center justify-center rounded-md bg-gray-100">
                        <svg class="h-6 w-6 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.116 3.434a1 1 0 00.95.69h3.61c.969 0 1.371 1.24.588 1.81l-2.92 2.122a1 1 0 00-.364 1.118l1.116 3.434c.3.921-.755 1.688-1.539 1.118l-2.92-2.122a1 1 0 00-1.176 0l-2.92 2.122c-.783.57-1.838-.197-1.539-1.118l1.116-3.434a1 1 0 00-.364-1.118L2.775 8.86c-.783-.57-.38-1.81.588-1.81h3.61a1 1 0 00.95-.69l1.116-3.434z" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="rounded-lg border border-gray-200 bg-white p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Average Price</p>
                        <p class="mt-1 text-2xl font-semibold text-gray-900">
                            {{ averagePrice }}
                        </p>
                    </div>
                    <div class="flex h-12 w-12 items-center justify-center rounded-md bg-gray-100">
                        <svg class="h-6 w-6 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <div class="rounded-lg border border-gray-200 bg-white">
            <div class="flex flex-col gap-4 border-b border-gray-200 px-6 py-4 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">Product Inventory</h3>
                    <p class="mt-1 text-sm text-gray-500">
                        Review product details, pricing, and publishing status across the catalog.
                    </p>
                </div>
                <div class="rounded-full border border-gray-200 bg-gray-50 px-4 py-2 text-sm text-gray-500">
                    Updated page {{ productsMeta.current_page ?? 1 }} of {{ productsMeta.last_page ?? 1 }}
                </div>
            </div>

            <div v-if="products.length" class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                                Product
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                                Slug
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                                Category
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                                Store
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                                Pricing
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                                Rating
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                                Visibility
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                                Created
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                                Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white">
                        <tr v-for="product in products" :key="product.id" class="hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-4">
                                    <div v-if="product.image" class="h-16 w-16 overflow-hidden rounded-2xl bg-gray-100">
                                        <img
                                            :src="`/storage/${product.image}`"
                                            :alt="product.name"
                                            class="h-full w-full object-cover"
                                        />
                                    </div>
                                    <div
                                        v-else
                                        class="flex h-16 w-16 items-center justify-center rounded-2xl bg-gray-100 text-sm font-semibold text-gray-700"
                                    >
                                        {{ productInitials(product.name) }}
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">
                                            {{ product.name || 'Unnamed Product' }}
                                        </p>
                                        <p class="mt-1 max-w-sm text-xs text-gray-500">
                                            {{ truncateText(product.description, 72) }}
                                        </p>
                                    </div>
                                </div>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-600">
                                {{ product.slug || '-' }}
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-600">
                                {{ product.category?.name || '-' }}
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-600">
                                {{ product.store?.name || '-' }}
                            </td>   
                            <td class="whitespace-nowrap px-6 py-4">
                                <p class="text-sm font-semibold text-gray-900">{{ formatCurrency(product.price) }}</p>
                                <p class="text-xs text-gray-500">
                                    Compare at {{ formatCurrency(product.compare_price) }}
                                </p>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <span class="text-sm font-medium text-gray-900">{{ formatRating(product.rating) }}</span>
                                    <div class="h-2 w-24 overflow-hidden rounded-full bg-gray-100">
                                        <div
                                            class="h-full rounded-full bg-gray-800"
                                            :style="{ width: `${ratingPercent(product.rating)}%` }"
                                        />
                                    </div>
                                </div>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4">
                                <span
                                    class="inline-flex items-center rounded-full px-2.5 py-1 text-xs font-medium"
                                    :class="featuredClasses(product.featured)"
                                >
                                    {{ product.featured ? 'Featured' : 'Standard' }}
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-600">
                                {{ formatDate(product.created_at) }}
                            </td>
                            <td class="whitespace-nowrap px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <Link
                                        :href="route('dashboard.products.edit', product.id)"
                                        as="button"
                                        class="rounded-full border border-gray-200 bg-gray-50 px-4 py-2 text-sm text-gray-500"
                                    >
                                        Edit    
                                    </Link>
                                    <Link
                                        method="delete" 
                                        as="button"
                                        :href="route('dashboard.products.destroy', product.id)"
                                        preserve-scroll
                                        class="rounded-full border border-gray-200 bg-gray-50 px-4 py-2 text-sm text-gray-500"
                                    >
                                        Delete
                                    </Link>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div v-else class="px-6 py-16 text-center">
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-gray-100">
                    <svg class="h-7 w-7 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                </div>
                <h3 class="mt-4 text-lg font-semibold text-gray-900">No products found</h3>
                <p class="mt-2 text-sm text-gray-500">
                    Products will appear here after they are added to the store catalog.
                </p>
            </div>

            <div
                v-if="paginationLinks.length"
                class="flex flex-col gap-4 border-t border-gray-200 px-6 py-4 md:flex-row md:items-center md:justify-between"
            >
                <div class="text-sm text-gray-500">
                    Showing {{ productsMeta.from ?? 0 }} to {{ productsMeta.to ?? 0 }} of
                    {{ productsMeta.total ?? products.length }} products
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <component
                        :is="link.url ? Link : 'span'"
                        v-for="(link, index) in paginationLinks"
                        :key="`${index}-${link.label}`"
                        :href="link.url || undefined"
                        preserve-scroll
                        class="inline-flex min-w-10 items-center justify-center rounded-md border px-3 py-2 text-sm transition"
                        :class="linkClasses(link)"
                    >
                        <span v-html="link.label" />
                    </component>
                </div>
            </div>
        </div>
    </main>
</template>

<script setup>
import { computed, h } from 'vue'
import { Link } from '@inertiajs/vue3'
import Layout from '../../Layouts/dashborad.vue'

defineOptions({
    layout: (h, page) =>
        h(Layout, null, {
            breadcrumb: () =>
                h(
                    'nav',
                    {
                        class: 'flex items-center text-sm text-gray-500',
                        'aria-label': 'Breadcrumb',
                    },
                    [
                        h(
                            Link,
                            {
                                href: route('dashboard.admins.index'),
                                class: 'font-medium text-gray-500 transition hover:text-gray-900',
                            },
                            {
                                default: () => 'Admin',
                            }
                        ),
                        h(
                            'span',
                            {
                                class: 'mx-2 text-gray-300',
                                'aria-hidden': 'true',
                            },
                            '/'
                        ),
                        h(
                            'span',
                            {
                                class: 'font-semibold text-gray-900',
                                'aria-current': 'page',
                            },
                            'Products'
                        ),
                    ]
                ),
            default: () => page,
        }),
})

const props = defineProps({
    products: {
        type: Object,
        default: () => ({ data: [], links: [] }),
    },
    filters: {
        type: Object,
        default: () => ({}),
    },
})

const products = computed(() => props.products?.data ?? [])
const paginationLinks = computed(() => props.products?.links ?? [])
const productsMeta = computed(() => ({
    current_page: props.products?.current_page,
    last_page: props.products?.last_page,
    from: props.products?.from,
    to: props.products?.to,
    total: props.products?.total,
}))

const featuredProducts = computed(() =>
    products.value.filter((product) => Boolean(product.featured)).length
)

const averagePrice = computed(() => {
    if (!products.value.length) {
        return formatCurrency(0)
    }

    const total = products.value.reduce((sum, product) => sum + Number(product.price ?? 0), 0)
    return formatCurrency(total / products.value.length)
})

const productInitials = (name) => {
    if (!name) {
        return 'PR'
    }

    return name
        .split(' ')
        .filter(Boolean)
        .slice(0, 2)
        .map((part) => part[0]?.toUpperCase())
        .join('')
}

const truncateText = (value, maxLength = 80) => {
    if (!value) {
        return 'No description available'
    }

    return value.length > maxLength ? `${value.slice(0, maxLength)}...` : value
}

const formatCurrency = (value) => {
    const amount = Number(value ?? 0)

    return new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: 'USD',
        minimumFractionDigits: 2,
    }).format(Number.isNaN(amount) ? 0 : amount)
}

const formatRating = (value) => {
    const rating = Number(value ?? 0)

    if (Number.isNaN(rating)) {
        return '0.0'
    }

    return rating.toFixed(1)
}

const ratingPercent = (value) => {
    const rating = Number(value ?? 0)

    if (Number.isNaN(rating)) {
        return 0
    }

    return Math.max(0, Math.min(100, (rating / 5) * 100))
}

const featuredClasses = (featured) => (featured
    ? 'bg-gray-900 text-white'
    : 'bg-gray-100 text-gray-700')

const formatDate = (value) => {
    if (!value) {
        return '-'
    }

    const date = new Date(value)

    if (Number.isNaN(date.getTime())) {
        return value
    }

    return date.toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
    })
}

const linkClasses = (link) => {
    if (!link.url) {
        return 'cursor-not-allowed border-gray-200 bg-gray-100 text-gray-400'
    }

    if (link.active) {
        return 'border-gray-900 bg-gray-900 text-white'
    }

    return 'border-gray-300 bg-white text-gray-700 hover:bg-gray-50'
}
</script>
