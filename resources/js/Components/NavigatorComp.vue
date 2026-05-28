<script setup>
import { Link, usePage } from '@inertiajs/vue3'

defineProps({
    navLinks: {
        type: Array,
        required: true,
    },
})

const page = usePage()

const isCurrent = (pattern) => {
    void page.url
    return route().current(pattern)
}
</script>

<template>
    <nav class="flex-1 space-y-2 overflow-y-auto px-4 py-6">
        <Link
            v-for="link in navLinks"
            :key="link.href"
            :href="link.href === '#' ? '#' : route(link.href)"
            class="flex items-center rounded-2xl px-4 py-3 text-sm font-medium transition duration-200"
            :class="
                link.href === '#'
                    ? 'text-[#bcc9c6] hover:bg-white/5'
                    : isCurrent(link.pattern)
                        ? 'border border-[#6bd8cb]/20 bg-[#6bd8cb]/12 text-[#dee4e1]'
                        : 'text-[#bcc9c6] hover:bg-white/5 hover:text-[#dee4e1]'
            "
        >
            <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="link.SvgIconPath" />
            </svg>
            {{ link.name }}
        </Link>
    </nav>
</template>
