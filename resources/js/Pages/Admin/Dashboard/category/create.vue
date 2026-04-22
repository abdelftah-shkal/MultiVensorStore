<template>
    <main class="p-8">
        <div class="mb-8 flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
            <div>
                <h2 class="text-2xl font-semibold text-gray-900">Create Category</h2>
                <p class="mt-1 text-sm text-gray-500">
                    Add a new category to organize products across the marketplace.
                </p>
            </div>

            <Link :href="route('dashboard.categories.index')"
                class="inline-flex items-center rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-50">
                Back to Categories
            </Link>
        </div>

        <div class="grid grid-cols-1 gap-6 xl:grid-cols-[1.4fr_0.6fr]">
            <div class="rounded-lg border border-gray-200 bg-white">
                <div class="border-b border-gray-200 px-6 py-4">
                    <h3 class="text-lg font-semibold text-gray-900">Category Information</h3>
                    <p class="mt-1 text-sm text-gray-500">
                        Fill out the main details before publishing the category.
                    </p>
                </div>

                <form class="space-y-6 p-6" @submit.prevent="submit" enctype="multipart/form-data">
                    <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                        <div class="md:col-span-2">
                            <label class="mb-2 block text-sm font-medium text-gray-700">
                                Category Name
                            </label>
                            <input v-model="form.name" type="text" placeholder="Enter category name"
                                class="w-full rounded-md border border-gray-300 px-4 py-2.5 text-sm focus:border-gray-400 focus:outline-none focus:ring-1 focus:ring-gray-400" />
                            <p v-if="form.errors.name" class="mt-2 text-sm text-red-600">
                                {{ form.errors.name }}
                            </p>
                        </div>



                        <div>
                            <label class="mb-2 block text-sm font-medium text-gray-700">
                                Status
                            </label>
                            <select v-model="form.status"
                                class="w-full rounded-md border border-gray-300 px-4 py-2.5 text-sm focus:border-gray-400 focus:outline-none focus:ring-1 focus:ring-gray-400">
                                <option value="active">Active</option>
                                <option value="inactive">Inactive</option>
                            </select>
                            <p v-if="form.errors.status" class="mt-2 text-sm text-red-600">
                                {{ form.errors.status }}
                            </p>
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium text-gray-700">
                                Parent Category
                            </label>
                            <select v-model="form.parent_id"
                                class="w-full rounded-md border border-gray-300 px-4 py-2.5 text-sm focus:border-gray-400 focus:outline-none focus:ring-1 focus:ring-gray-400">
                                <option :value="null">Main category</option>
                                <option v-for="category in categories" :key="category.id" :value="category.id">
                                    {{ category.name }}
                                </option>
                            </select>
                            <p v-if="form.errors.parent_id" class="mt-2 text-sm text-red-600">
                                {{ form.errors.parent_id }}
                            </p>
                        </div>



                        <div class="md:col-span-2">
                            <label class="mb-2 block text-sm font-medium text-gray-700">
                                Description
                            </label>
                            <textarea v-model="form.description" rows="5"
                                placeholder="Write a short description for this category"
                                class="w-full rounded-md border border-gray-300 px-4 py-3 text-sm focus:border-gray-400 focus:outline-none focus:ring-1 focus:ring-gray-400" />
                            <p v-if="form.errors.description" class="mt-2 text-sm text-red-600">
                                {{ form.errors.description }}
                            </p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-start">

                        <!-- Upload Section -->
                        <div>
                            <label class="mb-2 block text-sm font-semibold text-gray-700">
                                Category Image
                            </label>

                            <!-- Upload Box -->
                            <div
                                class="relative flex flex-col items-center justify-center w-full h-44 border-2 border-dashed border-gray-300 rounded-2xl cursor-pointer hover:border-gray-400 transition bg-gray-50">
                                <input type="file" @change="handleFileChange"
                                    class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" />

                                <div class="text-center">
                                    <p class="text-sm text-gray-500">
                                        Drag & drop or click to upload
                                    </p>
                                    <p class="text-xs text-gray-400 mt-1">
                                        PNG, JPG up to 2MB
                                    </p>
                                </div>
                            </div>

                            <p v-if="form.errors.image" class="mt-2 text-sm text-red-600">
                                {{ form.errors.image }}
                            </p>
                        </div>

                        <!-- Preview Section -->
                        <div class="flex flex-col items-center">
                            <label class="mb-2 block text-sm font-semibold text-gray-700">
                                Preview
                            </label>

                            <div
                                class="relative w-44 h-44 rounded-2xl overflow-hidden border border-gray-200 shadow-sm bg-white flex items-center justify-center">
                                <img v-if="previewImage" :src="previewImage" :alt="form.name"
                                    class="w-full h-full object-cover" />

                                <span v-else class="text-gray-400 text-sm">
                                    No Image
                                </span>

                                <!-- Delete Button -->
                                <button v-if="previewImage" @click="previewImage = null; form.image = null"
                                    class="absolute top-2 right-2 bg-black/60 text-white text-xs px-2 py-1 rounded-md hover:bg-black">
                                    ✕
                                </button>
                            </div>
                        </div>

                    </div>

                    <div class="flex flex-wrap items-center gap-3 border-t border-gray-200 pt-6">
                        <button type="submit" :disabled="form.processing"
                            class="inline-flex items-center rounded-md bg-gray-900 px-4 py-2 text-sm font-medium text-white transition hover:bg-gray-800 disabled:cursor-not-allowed disabled:opacity-70">
                            {{ form.processing ? 'Saving...' : 'Save Category' }}
                        </button>

                        <Link :href="route('dashboard.categories.index')"
                            class="inline-flex items-center rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-50">
                            Cancel
                        </Link>
                    </div>
                </form>
            </div>

            <div class="space-y-6">
                <div class="rounded-lg border border-gray-200 bg-white">
                    <div class="border-b border-gray-200 px-6 py-4">
                        <h3 class="text-lg font-semibold text-gray-900">Preview</h3>
                    </div>

                    <div class="p-6">
                        <div class="rounded-lg border border-gray-200 bg-gray-50 p-5">
                            <div class="flex items-center gap-3">
                                <div
                                    class="flex h-11 w-11 items-center justify-center rounded-md bg-gray-200 text-sm font-semibold text-gray-700">
                                    {{ initials }}
                                </div>
                                <div>
                                    <p class="text-sm font-semibold text-gray-900">
                                        {{ form.name || 'New Category' }}
                                    </p>
                                    <p class="text-xs text-gray-500">
                                        {{ form.slug || 'category-slug' }}
                                    </p>
                                </div>
                            </div>

                            <p class="mt-4 text-sm leading-6 text-gray-600">
                                {{ form.description || 'Category description preview will appear here.' }}
                            </p>

                            <div class="mt-4 flex items-center gap-2">
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium"
                                    :class="form.status === 'active' ? 'bg-gray-200 text-gray-800' : 'bg-gray-100 text-gray-600'">
                                    {{ form.status }}
                                </span>
                                <span class="text-xs text-gray-500">
                                    {{ parentLabel }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="rounded-lg border border-gray-200 bg-white">
                    <div class="border-b border-gray-200 px-6 py-4">
                        <h3 class="text-lg font-semibold text-gray-900">Publishing Notes</h3>
                    </div>

                    <div class="space-y-4 p-6 text-sm text-gray-600">
                        <div class="rounded-lg border border-gray-200 bg-gray-50 p-4">
                            The slug should be unique because the database migration enforces it.
                        </div>
                        <div class="rounded-lg border border-gray-200 bg-gray-50 p-4">
                            Use a parent category only when this category should be nested.
                        </div>
                        <div class="rounded-lg border border-gray-200 bg-gray-50 p-4">
                            Set status to inactive if the category should exist without being visible yet.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</template>

<script setup>
import { computed, h, watch, onUnmounted, ref } from 'vue'
import { Link, useForm } from '@inertiajs/vue3'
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
                            Link,
                            {
                                href: route('dashboard.categories.index'),
                                class: 'font-medium text-gray-500 transition hover:text-gray-900',
                            },
                            {
                                default: () => 'Categories',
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
                            'Create'
                        ),
                    ]
                ),
            default: () => page,
        }),
})

const props = defineProps({
    categories: {
        type: Array,
        default: () => [],
    },
})

const form = useForm({
    name: '',
    description: '',
    image: null,
    status: 'active',
    parent_id: null,
})

const previewImage = ref(null)


const handleFileChange = (e) => {
    form.image = e.target.files[0]
    if (previewImage.value) {
        URL.revokeObjectURL(previewImage.value)
    }
    previewImage.value = URL.createObjectURL(e.target.files[0])
}
onUnmounted(() => {
    if (previewImage.value) {
        URL.revokeObjectURL(previewImage.value)
    }
})
// watch(
//     () => form.name,
//     (value) => {
//         if (!form.slug || form.slug === slugify(form.name)) {
//             form.slug = slugify(value)
//         }
//     }
// )

const initials = computed(() => {
    if (!form.name) {
        return 'NC'
    }

    return form.name
        .split(' ')
        .filter(Boolean)
        .slice(0, 2)
        .map((part) => part[0]?.toUpperCase())
        .join('')
})

const parentLabel = computed(() => {
    if (!form.parent_id) {
        return 'Main category'
    }

    const parentId = Number(form.parent_id)
    const parent = props.categories.find((category) => Number(category.id) === parentId)
    return parent ? `Child of ${parent.name}` : 'Child category'
})

const submit = () => {
    form.post(route('dashboard.categories.store'))
}


</script>
