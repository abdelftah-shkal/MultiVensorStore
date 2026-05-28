<template>
    <main class="p-8">
        <div class="mb-8 flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
            <div>
                <h2 class="text-2xl font-semibold text-gray-900">Categories</h2>
                <p class="mt-1 text-sm text-gray-500">
                    Manage category structure, review status, and keep the catalog organized.
                </p>
            </div>

            <div class="flex items-center gap-3">
                <Link :href="route('dashboard.categories.create')"
                    v-if="!trash"
                    class="inline-flex items-center rounded-md bg-gray-900 px-4 py-2 text-sm font-medium text-white transition hover:bg-gray-800">
                    Add Category
                </Link>
                <Link :href="route('dashboard.categories.trash')"
                    v-if="!trash"
                    class="inline-flex items-center rounded-md bg-gray-700 px-4 py-2 text-sm font-medium text-white transition hover:bg-gray-800">
                    Trash
                </Link> 
                <Link :href="route('dashboard.categories.index')"
                    v-if="trash"
                    class="inline-flex items-center rounded-md bg-gray-700 px-4 py-2 text-sm font-medium text-white transition hover:bg-gray-800">
                    Back to Categories
                </Link>
            </div>
        </div>

        <div class="mb-8 grid grid-cols-1 gap-6 md:grid-cols-3">
            <div class="rounded-lg border border-gray-200 bg-white p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Total Categories</p>
                        <p class="mt-1 text-2xl font-semibold text-gray-900">
                            {{ categories.length }}
                        </p>
                    </div>
                    <div class="flex h-12 w-12 items-center justify-center rounded-md bg-gray-100">
                        <svg class="h-6 w-6 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-7 7-7-7" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="rounded-lg border border-gray-200 bg-white p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Active Categories</p>
                        <p class="mt-1 text-2xl font-semibold text-gray-900">
                            {{ activeCategories }}
                        </p>
                    </div>
                    <div class="flex h-12 w-12 items-center justify-center rounded-md bg-gray-100">
                        <svg class="h-6 w-6 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="rounded-lg border border-gray-200 bg-white p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600">Parent Categories</p>
                        <p class="mt-1 text-2xl font-semibold text-gray-900">
                            {{ parentCategories }}
                        </p>
                    </div>
                    <div class="flex h-12 w-12 items-center justify-center rounded-md bg-gray-100">
                        <svg class="h-6 w-6 text-gray-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 7h18M6 12h12M10 17h4" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <div class="rounded-lg border border-gray-200 bg-white">
            <div
                class="flex flex-col gap-4 border-b border-gray-200 px-6 py-4 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">Category List</h3>
                    <p class="mt-1 text-sm text-gray-500">
                        Review category details and manage individual records.
                    </p>
                </div>
                <div class="w-full max-w-sm">
                    <div class="relative">
                        <label for="category-search" class="sr-only">Search categories</label>
                        <input id="category-search" type="text" placeholder="Search categories…"
                            aria-label="Search categories"
                            class="w-full rounded-md border border-gray-300 py-2 pl-10 pr-4 text-sm focus:border-gray-400 focus:outline-none focus:ring-1 focus:ring-gray-400" />
                        <svg class="absolute left-3 top-2.5 h-4 w-4 text-gray-400" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            <div v-if="categories.length" class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                                Image
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                                Category
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                                Slug
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                                Description
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                                Parent
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                                Status
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider text-gray-500">
                                Created
                            </th>
                            <th class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider text-gray-500">
                                Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 bg-white">
                        <tr v-for="category in categories" :key="category.id" class="hover:bg-gray-50">
                            <td>
                                <div v-if="category.image" class="flex items-center gap-3">
                                    <img class="relative inline-block h-24 w-24 rounded-2xl object-cover object-center"
                                        :alt="category.name"
                                        width="96"
                                        height="96"
                                        loading="lazy"
                                        :src="`/storage/${category.image}`" />
                                </div>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4">
                                
                                <div  class="flex items-center gap-3">
                                    <div
                                        class="flex h-10 w-10 items-center justify-center rounded-md bg-gray-100 text-sm font-semibold text-gray-700">
                                        {{ categoryInitials(category.name) }}
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">
                                            {{ category.name || 'Unnamed Category' }}
                                        </p>
                                        <p class="text-xs text-gray-500">ID #{{ category.id }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-600">
                                {{ category.slug || '-' }}
                            </td>
                            <td class="px-6 py-4 text-sm text-gray-600">
                                <p class="max-w-xs truncate">
                                    {{ category.description || 'No description available' }}
                                </p>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-600">
                                {{ category.parent_id || 'Main category' }}
                            </td>
                            <td class="whitespace-nowrap px-6 py-4">
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium"
                                    :class="statusClasses(category.status)">
                                    {{ formatStatus(category.status) }}
                                </span>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-600">
                                {{ formatDate(category.created_at) }}
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-right" v-if="!trash">
                                <div class="flex items-center justify-end gap-2">
                                    <Link :href="route('dashboard.categories.edit', category.id)"
                                        class="rounded-md border border-gray-300 px-3 py-1.5 text-xs font-medium text-gray-700 transition hover:bg-gray-50">
                                        Edit
                                    </Link>
                                    <button type="button"
                                        @click="deleteCategory(category)"
                                        class="rounded-md bg-gray-900 px-3 py-1.5 text-xs font-medium text-white transition hover:bg-gray-800">
                                        Delete
                                    </button>
                                </div>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-right" v-if="trash">
                                <div class="flex items-center justify-end gap-2">
                                    <Link :href="route('dashboard.categories.restore', category.id)" method="put"
                                        class="rounded-md border border-gray-300 px-3 py-1.5 text-xs font-medium text-gray-700 transition hover:bg-gray-50">
                                        Restore
                                    </Link>
                                    <button type="button"
                                        @click="forceDeleteCategory(category)"
                                        class="rounded-md bg-gray-900 px-3 py-1.5 text-xs font-medium text-white transition hover:bg-gray-800">
                                        Force Delete
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div v-else class="px-6 py-16 text-center">
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-gray-100">
                    <svg class="h-7 w-7 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-7 7-7-7" />
                    </svg>
                </div>
                <h3 class="mt-4 text-lg font-semibold text-gray-900">No categories found</h3>
                <p class="mt-2 text-sm text-gray-500">
                    Start by creating your first category for the marketplace.
                </p>
                <div class="mt-6">
                    <Link :href="route('dashboard.categories.create')"
                        class="inline-flex items-center rounded-md bg-gray-900 px-4 py-2 text-sm font-medium text-white transition hover:bg-gray-800">
                        Add Category
                    </Link>
                </div>
            </div>

            <div
                v-if="paginationLinks.length"
                class="flex flex-col gap-4 border-t border-gray-200 px-6 py-4 md:flex-row md:items-center md:justify-between"
            >
                <div class="text-sm text-gray-500">
                    Showing {{ paginationMeta.from ?? 0 }} to {{ paginationMeta.to ?? 0 }} of
                    {{ paginationMeta.total ?? categories.length }} categories
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <component
                        :is="link.url ? Link : 'span'"
                        v-for="(link, index) in paginationLinks"
                        :key="`${index}-${link.label}`"
                        :href="link.url || undefined"
                        preserve-scroll
                        class="inline-flex min-w-10 items-center justify-center rounded-md border px-3 py-2 text-sm transition-colors"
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
import { Link, router, usePage } from '@inertiajs/vue3'
import Layout from '../../Layouts/dashborad.vue'
import { formatDate as formatAppDate } from '@/lib/intl'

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
                            'Categories'
                        ),
                    ]
                ),
            default: () => page,
        }),
})

const props = defineProps({
    categories: {
        type: Object,
        default: () => ({ data: [] }),
    },
    filters: {
        type: Object,
        default: () => ({}),
    },
    trash:{
        type: Boolean,
        default: false,
    }
})

const page = usePage()

const categories = computed(() => props.categories?.data ?? [])
const paginationLinks = computed(() => props.categories?.links ?? [])
const paginationMeta = computed(() => ({
    from: props.categories?.from,
    to: props.categories?.to,
    total: props.categories?.total,
}))

const activeCategories = computed(() =>
    categories.value.filter((category) => {
        const status = String(category.status ?? '').toLowerCase()
        return status === 'active' || status === '1' || status === 'true'
    }).length
)

const parentCategories = computed(() =>
    categories.value.filter((category) => !category.parent_id).length
)

const categoryInitials = (name) => {
    if (!name) {
        return 'C'
    }

    return name
        .split(' ')
        .filter(Boolean)
        .slice(0, 2)
        .map((part) => part[0]?.toUpperCase())
        .join('')
}

const formatStatus = (status) => {
    if (status === null || status === undefined || status === '') {
        return 'Unknown'
    }

    const normalized = String(status).toLowerCase()

    if (normalized === '1' || normalized === 'true') {
        return 'Active'
    }

    if (normalized === '0' || normalized === 'false') {
        return 'Inactive'
    }

    return String(status)
}

const statusClasses = (status) => {
    const normalized = String(status ?? '').toLowerCase()

    if (normalized === 'active' || normalized === '1' || normalized === 'true') {
        return 'bg-gray-100 text-gray-800'
    }

    if (normalized === 'inactive' || normalized === '0' || normalized === 'false') {
        return 'bg-gray-200 text-gray-700'
    }

    return 'bg-gray-100 text-gray-600'
}

const formatDate = (value) => formatAppDate(value, page)

const linkClasses = (link) => {
    if (!link.url) {
        return 'cursor-not-allowed border-gray-200 bg-gray-100 text-gray-400'
    }

    if (link.active) {
        return 'border-gray-900 bg-gray-900 text-white'
    }

    return 'border-gray-300 bg-white text-gray-700 hover:bg-gray-50'
}

const deleteCategory = (category) => {
    if (!window.confirm(`Delete "${category.name || 'this category'}"? You can restore it from trash later.`)) {
        return
    }

    router.delete(route('dashboard.categories.destroy', category.id), {
        preserveScroll: true,
    })
}

const forceDeleteCategory = (category) => {
    if (!window.confirm(`Permanently delete "${category.name || 'this category'}"? This action cannot be undone.`)) {
        return
    }

    router.delete(route('dashboard.categories.forceDelete', category.id), {
        preserveScroll: true,
    })
}
</script>
