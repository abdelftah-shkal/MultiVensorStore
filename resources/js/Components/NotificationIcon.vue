<script setup>
import { ref, computed, onMounted, onUnmounted, watch } from 'vue'
import { Link, usePage } from '@inertiajs/vue3'

const page = usePage()

const notifications = ref(page.props.notifications || [])
const unreadCount = computed(() => notifications.value.length)

watch(() => page.props.notifications, (newVals) => {
    notifications.value = newVals || []
})

const isOpen = ref(false)
const dropdownRef = ref(null)

const toggleDropdown = () => {
    isOpen.value = !isOpen.value
}

const closeDropdown = (e) => {
    if (dropdownRef.value && !dropdownRef.value.contains(e.target)) {
        isOpen.value = false
    }
}

const formatTime = (dateStr) => {
    if (!dateStr) return 'Just now'
    const date = new Date(dateStr)
    const now = new Date()
    const diffMs = now - date
    const diffMins = Math.floor(diffMs / 60000)
    const diffHours = Math.floor(diffMins / 60)
    const diffDays = Math.floor(diffHours / 24)

    if (diffMins < 1) return 'Just now'
    if (diffMins < 60) return `${diffMins}m ago`
    if (diffHours < 24) return `${diffHours}h ago`
    if (diffDays < 7) return `${diffDays}d ago`
    return date.toLocaleDateString()
}

onMounted(() => {
    document.addEventListener('click', closeDropdown)

    const userId = page.props.auth.user.id

    Echo.private(`App.Models.User.${userId}`)
        .notification((notification) => {
            // Normalize broadcast notification to match database format
            const normalizedNotification = {
                id: notification.id,
                type: notification.type,
                created_at: new Date().toISOString(),
                data: {
                    title: notification.title,
                    message: notification.message,
                    icon: notification.icon,
                    url: notification.url,
                    amount: notification.amount
                }
            }
            notifications.value.unshift(normalizedNotification)
        })
})

onUnmounted(() => {
    document.removeEventListener('click', closeDropdown)
})
</script>

<template>
    <div class="relative" ref="dropdownRef">
        <button
            @click="toggleDropdown"
            class="relative inline-flex items-center justify-center rounded-full border border-white/10 bg-white/5 p-2.5 text-[#bcc9c6] shadow-sm transition-colors hover:bg-white/10 hover:text-[#dee4e1] focus:outline-none focus:ring-2 focus:ring-[#6bd8cb]/50"
            :aria-expanded="isOpen"
            aria-label="Notifications"
        >
            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0a3 3 0 11-6 0m6 0H9" />
            </svg>

            <span v-if="unreadCount > 0" class="absolute -right-1.5 -top-1.5 inline-flex min-w-[20px] items-center justify-center rounded-full bg-[#ffb4ab] px-1.5 py-0.5 text-[10px] font-bold text-[#0f1413] leading-none">
                {{ unreadCount > 9 ? '9+' : unreadCount }}
            </span>
        </button>

        <transition
            enter-active-class="transition duration-200 ease-out"
            enter-from-class="translate-y-2 opacity-0 scale-95"
            enter-to-class="translate-y-0 opacity-100 scale-100"
            leave-active-class="transition duration-150 ease-in"
            leave-from-class="translate-y-0 opacity-100 scale-100"
            leave-to-class="translate-y-2 opacity-0 scale-95"
        >
            <div
                v-if="isOpen"
                class="absolute right-0 mt-3 w-80 md:w-96 rounded-2xl border border-white/10 bg-[#0f1413]/95 p-4 backdrop-blur-xl shadow-2xl z-50 origin-top-right flex flex-col"
            >
                <div class="mb-3 flex items-center justify-between">
                    <div>
                        <h3 class="text-base font-semibold text-[#dee4e1]">Notifications</h3>
                        <p class="text-sm text-[#879391]">{{ unreadCount }} unread</p>
                    </div>
                </div>

                <div class="flex flex-col gap-2 max-h-80 overflow-y-auto pr-1 custom-scrollbar">
                    <div
                        v-for="notification in notifications"
                        :key="notification.id"
                        class="group rounded-xl border border-white/5 bg-white/5 p-3 transition-colors hover:bg-white/10"
                    >
                        <div class="flex items-start gap-3">
                            <div class="mt-0.5 flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-lg bg-[#6bd8cb]/15">
                                <svg class="h-4 w-4 text-[#6bd8cb]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-[#dee4e1] truncate">{{ notification.data?.title || 'Notification' }}</p>
                                <p class="mt-0.5 text-xs text-[#879391] line-clamp-2">{{ notification.data?.message }}</p>
                                <p class="mt-1 text-[11px] text-[#5c6b68]">{{ formatTime(notification.created_at) }}</p>
                            </div>
                        </div>
                        <Link
                            v-if="notification.data?.url"
                            :href="notification.data.url"
                            class="mt-2 inline-block text-xs font-semibold text-[#6bd8cb] opacity-0 transition-opacity group-hover:opacity-100"
                            @click="isOpen = false"
                        >
                            View details &rarr;
                        </Link>
                    </div>
                </div>

                <div v-if="notifications.length === 0" class="py-8 text-center">
                    <svg class="mx-auto h-10 w-10 text-[#3d4f4b]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0a3 3 0 11-6 0m6 0H9" />
                    </svg>
                    <p class="mt-3 text-sm text-[#879391]">No notifications yet</p>
                </div>
            </div>
        </transition>
    </div>
</template>

<style scoped>
.custom-scrollbar::-webkit-scrollbar {
    width: 6px;
}
.custom-scrollbar::-webkit-scrollbar-track {
    background: rgba(255, 255, 255, 0.02);
    border-radius: 4px;
}
.custom-scrollbar::-webkit-scrollbar-thumb {
    background: rgba(255, 255, 255, 0.1);
    border-radius: 4px;
}
.custom-scrollbar::-webkit-scrollbar-thumb:hover {
    background: rgba(255, 255, 255, 0.2);
}
</style>
