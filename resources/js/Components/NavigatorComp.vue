<script setup>
import { computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';

defineProps({
    navLinks: {
        type: Array,
        required: true
    }
});

const page = usePage();

const isCurrent = (pattern) => {
    // Access page.url to make this reactive on navigation
    void page.url;
    return route().current(pattern);
};
</script>

<template>
    <nav class="flex-1 space-y-1 overflow-y-auto px-4 py-6">
        <Link v-for="link in navLinks" :key="link.href" :href="link.href === '#' ? '#' : route(link.href)"
            class="flex items-center rounded-md px-4 py-2.5 text-sm font-medium transition" :class="link.href === '#'
                    ? 'text-gray-600 hover:bg-gray-50'
                    : isCurrent(link.pattern )
                        ? 'bg-gray-100 text-gray-900'
                        : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900'
                ">
            <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="link.SvgIconPath" />
            </svg>
            {{ link.name }}
        </Link>
    </nav>
</template>