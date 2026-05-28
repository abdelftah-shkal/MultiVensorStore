<template>
    <main class="p-8">
        <div class="mb-8 flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
            <div>
                <h2 class="text-3xl font-bold tracking-tight text-gray-900">Edit Product</h2>
                <p class="mt-2 text-sm text-gray-500">
                    Update the details, pricing, and category for this product.
                </p>
            </div>
            <div class="flex items-center gap-3">
                <Link
                    :href="route('dashboard.products.index')"
                    class="inline-flex items-center justify-center rounded-xl border border-gray-300 bg-white px-5 py-2.5 text-sm font-medium text-gray-700 shadow-sm transition-colors hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                >
                    Cancel
                </Link>
                <button
                    @click="submit"
                    :disabled="form.processing"
                    class="inline-flex items-center justify-center rounded-xl border border-transparent bg-gradient-to-r from-indigo-600 to-purple-600 px-6 py-2.5 text-sm font-medium text-white shadow-sm transition-[background-color,box-shadow] hover:from-indigo-700 hover:to-purple-700 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-75"
                >
                    <svg v-if="form.processing" class="-ml-1 mr-2 h-4 w-4 animate-spin text-white" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    Save Changes
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-8 lg:grid-cols-3">
            <div class="col-span-1 lg:col-span-2 space-y-8">
                <!-- General Information -->
                <div class="rounded-3xl border border-gray-100 bg-white shadow-sm transition-shadow hover:shadow-md">
                    <div class="border-b border-gray-100 px-8 py-6">
                        <h3 class="text-lg font-semibold text-gray-900">General Information</h3>
                    </div>
                    
                    <div class="p-8 space-y-6">
                        <!-- Product Name -->
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700">Product Name</label>
                            <div class="mt-1">
                                <input type="text" id="name" v-model="form.name" class="block w-full rounded-xl border-gray-300 px-4 py-3 shadow-sm transition-colors focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" placeholder="e.g. Premium Wireless Headphones" />
                            </div>
                            <div v-if="form.errors.name" class="mt-1 text-sm text-red-600">{{ form.errors.name }}</div>
                        </div>
                        
                        <!-- Description -->
                        <div>
                            <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                            <div class="mt-1">
                                <textarea id="description" v-model="form.description" rows="4" class="block w-full rounded-xl border-gray-300 px-4 py-3 shadow-sm transition-colors focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" placeholder="Describe the product details…"></textarea>
                            </div>
                            <div v-if="form.errors.description" class="mt-1 text-sm text-red-600">{{ form.errors.description }}</div>
                        </div>
                        <div>
                            <label for="tags" class="block text-sm font-medium text-gray-700">Tags</label>
                            <div class="mt-1">
                                <input type="text" id="tags" ref="tagsInput" :value="form.tags" class="block w-full rounded-xl border-gray-300 px-4 py-3 shadow-sm transition-colors focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" placeholder="Enter tags" />
                            </div>
                            <div v-if="form.errors.tags" class="mt-1 text-sm text-red-600">{{ form.errors.tags }}</div>
                        </div>
                    </div>
                </div>

                <!-- Pricing & Media -->
                <div class="rounded-3xl border border-gray-100 bg-white shadow-sm transition-shadow hover:shadow-md">
                    <div class="border-b border-gray-100 px-8 py-6">
                        <h3 class="text-lg font-semibold text-gray-900">Pricing & Media</h3>
                    </div>
                    
                    <div class="p-8 space-y-6">
                        <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                            <!-- Price -->
                            <div>
                                <label for="price" class="block text-sm font-medium text-gray-700">Price ($)</label>
                                <div class="mt-1 relative rounded-md shadow-sm">
                                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                        <span class="text-gray-500 sm:text-sm">$</span>
                                    </div>
                                    <input type="number" step="0.01" id="price" v-model="form.price" class="block w-full rounded-xl border-gray-300 pl-7 pr-12 py-3 shadow-sm transition-colors focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" placeholder="0.00" />
                                </div>
                                <div v-if="form.errors.price" class="mt-1 text-sm text-red-600">{{ form.errors.price }}</div>
                            </div>
                            
                            <!-- Image -->
                            <div>
                                <label for="image" class="block text-sm font-medium text-gray-700">Image URL / Path</label>
                                <div class="mt-1">
                                    <input type="text" id="image" v-model="form.image" class="block w-full rounded-xl border-gray-300 px-4 py-3 shadow-sm transition-colors focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm" placeholder="Enter image link or path" />
                                </div>
                                <div v-if="form.errors.image" class="mt-1 text-sm text-red-600">{{ form.errors.image }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="col-span-1 space-y-8">
                <!-- Organization -->
                <div class="rounded-3xl border border-gray-100 bg-white shadow-sm transition-shadow hover:shadow-md">
                    <div class="border-b border-gray-100 px-8 py-6">
                        <h3 class="text-lg font-semibold text-gray-900">Organization</h3>
                    </div>
                    
                    <div class="p-8 space-y-6">
                        <!-- Category -->
                        <div>
                            <label for="category_id" class="block text-sm font-medium text-gray-700">Category</label>
                            <div class="mt-1">
                                <select id="category_id" v-model="form.category_id" class="block w-full rounded-xl border-gray-300 px-4 py-3 shadow-sm transition-colors focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                    <option value="" disabled>Select a category</option>
                                    <option v-for="category in categories" :key="category.id" :value="category.id">
                                        {{ category.name }}
                                    </option>
                                </select>
                            </div>
                            <div v-if="form.errors.category_id" class="mt-1 text-sm text-red-600">{{ form.errors.category_id }}</div>
                        </div>
                    </div>
                </div>
                
                <!-- Status Preview -->
                <div class="rounded-3xl border border-indigo-100 bg-indigo-50 p-6 shadow-sm">
                    <div class="flex items-start">
                        <div class="flex-shrink-0">
                            <svg class="h-6 w-6 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" />
                            </svg>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-indigo-800">Status Update</h3>
                            <div class="mt-2 text-sm text-indigo-700">
                                <p>Editing the product will immediately update it on the store once you save changes.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</template>

<script setup>
import { h, ref, onMounted } from 'vue'
import { Link, useForm } from '@inertiajs/vue3'
import Layout from '../../Layouts/dashborad.vue'
import Tagify from '@yaireo/tagify'
import '@yaireo/tagify/dist/tagify.css'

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
                                href: route('dashboard.products.index'),
                                class: 'font-medium text-gray-500 transition hover:text-gray-900',
                            },
                            {
                                default: () => 'Products',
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
                            'Edit'
                        ),
                    ]
                ),
            default: () => page,
        }),
})

const props = defineProps({
    product: {
        type: Object,
        required: true,
    },
    categories: {
        type: Array,
        default: () => [],
    },
})

const form = useForm({
    name: props.product.name || '',
    description: props.product.description || '',
    price: props.product.price || '',
    image: props.product.image || '',
    category_id: props.product.category_id || '',
    tags: props.product.tags ? props.product.tags.map(t => t.name).join(' ') : '',
})

const tagsInput = ref(null)

onMounted(() => {
    const tagify = new Tagify(tagsInput.value, {
        delimiters: " ", // This makes space trigger a new tag
        // originalInputValueFormat: valuesArr => valuesArr.map(item => item.value).join(' ')
    })

    // Listen to changes from Tagify and update the Inertia form state
    tagify.on('change', (e) => {
        form.tags = e.detail.value
    })
})

const submit = () => {
    // Note: If using file uploads in the future, this might need to change to post() with _method: 'put'
    form.put(route('dashboard.products.update', props.product.id), {
        preserveScroll: true,
    })
}
</script>
