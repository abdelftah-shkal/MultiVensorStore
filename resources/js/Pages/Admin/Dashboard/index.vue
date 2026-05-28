<template>
    <main class="px-6 py-8 xl:px-8">
        <div class="mb-8 flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
            <div>
                <span class="store-eyebrow">Overview</span>
                <h2 class="mt-4 text-3xl font-bold text-[#dee4e1]">Admin dashboard</h2>
                <p class="mt-2 max-w-2xl text-sm leading-7 text-[#879391]">
                    This view now reflects actual records in the application instead of mock revenue, vendor, or order data.
                </p>
            </div>
            <div class="dashboard-chip">Live database summary</div>
        </div>

        <div class="mb-8 grid gap-6 md:grid-cols-2 xl:grid-cols-5">
            <article
                v-for="card in statCards"
                :key="card.label"
                class="store-surface p-6"
            >
                <p class="text-xs font-semibold uppercase tracking-[0.22em] text-[#879391]">{{ card.label }}</p>
                <p class="mt-4 text-3xl font-bold text-[#dee4e1]">{{ card.value }}</p>
                <p class="mt-3 text-sm leading-6 text-[#879391]">{{ card.help }}</p>
            </article>
        </div>

        <div class="grid gap-6 xl:grid-cols-2">
            <section class="store-surface overflow-hidden">
                <div class="flex items-center justify-between border-b border-white/8 px-6 py-5">
                    <div>
                        <h3 class="text-xl font-semibold text-[#dee4e1]">Recent products</h3>
                        <p class="mt-1 text-sm text-[#879391]">Latest items currently stored in the catalog.</p>
                    </div>
                    <Link :href="route('dashboard.products.index')" class="dashboard-btn dashboard-btn-secondary">
                        View products
                    </Link>
                </div>

                <div v-if="recentProducts.length" class="px-6 py-2">
                    <div
                        v-for="product in recentProducts"
                        :key="product.id"
                        class="dashboard-table-row flex items-center justify-between gap-4 py-4"
                    >
                        <div class="min-w-0">
                            <p class="truncate text-sm font-semibold text-[#dee4e1]">{{ product.name }}</p>
                            <p class="mt-1 text-xs text-[#879391]">
                                {{ product.category?.name || 'No category' }} · {{ product.store?.name || 'No store' }}
                            </p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-semibold text-[#dee4e1]">{{ formatCurrency(product.price) }}</p>
                            <p class="mt-1 text-xs text-[#879391]">{{ formatDate(product.created_at) }}</p>
                        </div>
                    </div>
                </div>

                <div v-else class="px-6 py-10 text-sm text-[#879391]">
                    No products are available yet.
                </div>
            </section>

            <section class="store-surface overflow-hidden">
                <div class="flex items-center justify-between border-b border-white/8 px-6 py-5">
                    <div>
                        <h3 class="text-xl font-semibold text-[#dee4e1]">Recent categories</h3>
                        <p class="mt-1 text-sm text-[#879391]">Newest category records and their current status.</p>
                    </div>
                    <Link :href="route('dashboard.categories.index')" class="dashboard-btn dashboard-btn-secondary">
                        View categories
                    </Link>
                </div>

                <div v-if="recentCategories.length" class="px-6 py-2">
                    <div
                        v-for="category in recentCategories"
                        :key="category.id"
                        class="dashboard-table-row flex items-center justify-between gap-4 py-4"
                    >
                        <div class="min-w-0">
                            <p class="truncate text-sm font-semibold text-[#dee4e1]">{{ category.name }}</p>
                            <p class="mt-1 text-xs text-[#879391]">{{ category.slug || 'No slug' }}</p>
                        </div>
                        <div class="text-right">
                            <span class="dashboard-chip">{{ formatStatus(category.status) }}</span>
                            <p class="mt-2 text-xs text-[#879391]">{{ formatDate(category.created_at) }}</p>
                        </div>
                    </div>
                </div>

                <div v-else class="px-6 py-10 text-sm text-[#879391]">
                    No categories are available yet.
                </div>
            </section>
        </div>
    </main>
</template>

<script setup>
import { computed, h } from 'vue'
import { Link, usePage } from '@inertiajs/vue3'
import Layout from '../Layouts/dashborad.vue'
import { formatCurrency as formatAppCurrency, formatDate as formatAppDate } from '@/lib/intl'

defineOptions({
    layout: (h, page) =>
        h(Layout, null, {
            breadcrumb: () =>
                h(
                    'nav',
                    {
                        class: 'flex items-center text-sm text-[#879391]',
                        'aria-label': 'Breadcrumb',
                    },
                    [
                        h('span', { class: 'font-semibold text-[#dee4e1]' }, 'Dashboard'),
                    ],
                ),
            default: () => page,
        }),
})

const props = defineProps({
    stats: {
        type: Object,
        default: () => ({}),
    },
    recentProducts: {
        type: Array,
        default: () => [],
    },
    recentCategories: {
        type: Array,
        default: () => [],
    },
})

const page = usePage()

const statCards = computed(() => [
    {
        label: 'Products',
        value: props.stats.products ?? 0,
        help: 'All product records in the system.',
    },
    {
        label: 'Active products',
        value: props.stats.activeProducts ?? 0,
        help: 'Products currently marked active.',
    },
    {
        label: 'Categories',
        value: props.stats.categories ?? 0,
        help: 'Available category records.',
    },
    {
        label: 'Stores',
        value: props.stats.stores ?? 0,
        help: 'Store entities available to the catalog.',
    },
    {
        label: 'Low stock',
        value: props.stats.lowStockProducts ?? 0,
        help: 'Products with stock at or below 5.',
    },
])

const formatCurrency = (value) => formatAppCurrency(value, page, {
    minimumFractionDigits: 0,
    maximumFractionDigits: 2,
})

const formatDate = (value) => formatAppDate(value, page)

const formatStatus = (status) => {
    if (!status) {
        return 'Unknown'
    }

    return String(status).replace(/^\w/, (char) => char.toUpperCase())
}
</script>
