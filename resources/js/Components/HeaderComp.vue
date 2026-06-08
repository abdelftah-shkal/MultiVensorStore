<script setup>
import { ref, watch } from 'vue'
import { router, Link } from '@inertiajs/vue3'
import { debounce } from 'lodash'
import NotificationIcon from '@/Components/NotificationIcon.vue'

const props = defineProps({
    user: {
        type: Object,
        required: true,
    },
    url: {
        type: String,
        required: true,
    },
    filters: {
        type: Object,
        default: () => ({}),
    },
})

const search = ref(props.filters?.search ?? '')

const sendSearch = debounce((value) => {
    router.get(
        props.url,
        { search: value },
        {
            preserveState: true,
            replace: true,
        },
    )
}, 500)

watch(search, (value) => {
    sendSearch(value)
})
</script>

<template>
    <header class="sticky top-0 z-20 border-b border-white/8 bg-[#0f1413]/85 px-6 py-4 backdrop-blur xl:px-8">
        <div class="flex flex-col gap-4 xl:flex-row xl:items-start xl:justify-between">
            <div class="flex flex-1 flex-col gap-3">
                <div v-if="$slots.breadcrumb" class="flex items-center text-sm text-[#879391]">
                    <slot name="breadcrumb" />
                </div>

                <div class="w-full max-w-md">
                    <div class="relative">
                        <label for="dashboard-search" class="sr-only">Search current page</label>
                        <input
                            id="dashboard-search"
                            v-model="search"
                            type="text"
                            placeholder="Search current page…"
                            aria-label="Search current page"
                            class="dashboard-input pl-11"
                        >
                        <svg class="absolute left-4 top-3.5 h-4 w-4 text-[#879391]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            <div class="flex items-center gap-3 self-start">
                <NotificationIcon />
                <div class="dashboard-chip">Admin workspace</div>
                <div class="flex items-center gap-3 rounded-2xl border border-white/10 bg-white/5 px-3 py-2 backdrop-blur">
                    <div class="flex h-9 w-9 items-center justify-center rounded-full bg-[#6bd8cb]/15 text-sm font-semibold text-[#6bd8cb]">
                        {{ user?.name?.charAt(0) || 'A' }}
                    </div>
                    <div>
                        <Link :href="route('profile.edit')" class="block text-sm font-semibold text-[#dee4e1]">
                            {{ user?.name || 'Guest' }}
                        </Link>
                        <p class="text-xs text-[#879391]">{{ user?.email || 'No email' }}</p>
                    </div>
                </div>
            </div>
        </div>
    </header>
</template>
