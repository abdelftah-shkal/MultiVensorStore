<script setup>
import { ref, watch } from 'vue';
import { router,Link } from '@inertiajs/vue3';
import { debounce } from 'lodash';

const props = defineProps({
    user: {
        type: Object,
        required: true
    },
    url: {
        type: String,
        required: true
    },
    filters: {
        type: Object,
        default: () => ({})
    }
});

const search = ref(props.filters?.search ?? '');

const sendSearch = debounce((value) => {
    router.get(props.url,
        { search: value },
        {
            preserveState: true,
            replace: true
        }
    )
}, 500)

watch(search, (value) => {
    sendSearch(value)
})

</script>

<template>
    <header class="bg-white border-b border-gray-200 px-8 py-4 sticky top-0 z-10">
        <div class="flex items-start justify-between gap-6">
            <div class="flex flex-1 flex-col gap-3">
                <div v-if="$slots.breadcrumb" class="flex items-center">
                    <slot name="breadcrumb" />
                </div>
                <div class="w-full max-w-md">
                    <div class="relative">
                        <input type="text" v-model="search" @input="sendSearch(search)" placeholder="Search..."
                            class="w-full pl-10 pr-4 py-2 text-sm border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-gray-400 focus:border-gray-400" />
                        <svg class="absolute left-3 top-2.5 h-4 w-4 text-gray-400" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div>
            </div>
            <div class="flex items-center space-x-4">
                <button class="relative p-2 text-gray-600 hover:text-gray-900 hover:bg-gray-100 rounded-md">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                    </svg>
                    <span class="absolute top-1.5 right-1.5 h-2 w-2 bg-gray-900 rounded-full"></span>
                </button>
                <div class="flex items-center space-x-3">
                    <div class="h-8 w-8 rounded-full bg-gray-300 flex items-center justify-center">
                        <span class="text-sm font-medium text-gray-700">{{ user?.name?.charAt(0) || 'A' }}</span>
                    </div>
                    <Link :href="route('profile.edit')" class="text-sm font-medium text-gray-700 ">{{ user?.name || 'Guest' }}</Link>
                </div>
            </div>
        </div>
    </header>

</template>