<template>
    <div class="min-h-screen bg-gray-50">
        <!-- Sidebar -->
        <aside class="fixed inset-y-0 left-0 w-64 bg-white border-r border-gray-200">
            <div class="flex flex-col h-full">
                <!-- Logo -->
                <div class="h-16 flex items-center px-6 border-b border-gray-200">
                    <h1 class="text-lg font-semibold text-gray-900">Admin Panel</h1>
                </div>

                <!-- Navigation -->
                <nav class="flex-1 space-y-1 overflow-y-auto px-4 py-6">
                    <Link
                        :href="route('dashboard.admins.index')"
                        :class="navLinkClass('dashboard.admins.*')"
                    >
                        <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        Dashboard
                    </Link>
                    <button type="button" class="flex w-full items-center rounded-md px-4 py-2.5 text-left text-sm font-medium text-gray-400">
                        <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        Vendors
                    </button>
                    <Link
                        :href="route('dashboard.categories.index')"
                        :class="navLinkClass('dashboard.categories.*')"
                    >
                        <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                        Categories
                    </Link>
                    <button type="button" class="flex w-full items-center rounded-md px-4 py-2.5 text-left text-sm font-medium text-gray-400">
                        <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                        Orders
                    </button>
                    <button type="button" class="flex w-full items-center rounded-md px-4 py-2.5 text-left text-sm font-medium text-gray-400">
                        <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                        </svg>
                        Transactions
                    </button>
                    <button type="button" class="flex w-full items-center rounded-md px-4 py-2.5 text-left text-sm font-medium text-gray-400">
                        <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z" />
                        </svg>
                        Reviews
                    </button>
                    <button type="button" class="flex w-full items-center rounded-md px-4 py-2.5 text-left text-sm font-medium text-gray-400">
                        <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                        Analytics
                    </button>
                </nav>

                <!-- Settings -->
                <div class="space-y-1 border-t border-gray-200 px-4 py-4">
                    <button type="button" class="flex w-full items-center rounded-md px-4 py-2.5 text-left text-sm font-medium text-gray-400">
                        <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.375-1.358 2.426-1.358 2.801 0a1.785 1.785 0 003.042 1.258c1.204.667 1.204 2.485 0 3.152a1.785 1.785 0 00-.768 3.042c-1.358.375-1.358 2.426 0 2.801a1.785 1.785 0 001.258 3.042c.667 1.204.667 1.204 0 2.485a1.785 1.785 0 00-3.042 1.258c-.375 1.358-2.426 1.358-2.801 0a1.785 1.785 0 00-3.042-1.258c-1.204-.667-1.204-2.485 0-3.152a1.785 1.785 0 00.768-3.042c1.358-.375 1.358-2.426 0-2.801a1.785 1.785 0 00-1.258-3.042c-.667-1.204-.667-1.204 0-2.485a1.785 1.785 0 003.042-1.258z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 12H8" />
                        </svg>
                        Settings
                    </button>
                    <Link :href="route('logout')" method="post" as="button" class="flex w-full items-center rounded-md px-4 py-2.5 text-left text-sm font-medium text-red-600 hover:bg-red-50 hover:text-red-700">
                        Logout
                    </Link>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <div class="pl-64">
            <!-- Top Header -->
            <header class="bg-white border-b border-gray-200 px-8 py-4 sticky top-0 z-10">
                <div class="flex items-start justify-between gap-6">
                    <div class="flex flex-1 flex-col gap-3">
                        <div v-if="$slots.breadcrumb" class="flex items-center">
                            <slot name="breadcrumb" />
                        </div>
                        <div class="w-full max-w-md">
                        <div class="relative">
                            <input type="text" placeholder="Search..." class="w-full pl-10 pr-4 py-2 text-sm border border-gray-300 rounded-md focus:outline-none focus:ring-1 focus:ring-gray-400 focus:border-gray-400" />
                            <svg class="absolute left-3 top-2.5 h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div>
                    </div>
                </div>
                    <div class="flex items-center space-x-4">
                        <button class="relative p-2 text-gray-600 hover:text-gray-900 hover:bg-gray-100 rounded-md">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                            </svg>
                            <span class="absolute top-1.5 right-1.5 h-2 w-2 bg-gray-900 rounded-full"></span>
                        </button>
                        <div class="flex items-center space-x-3">
                            <div class="h-8 w-8 rounded-full bg-gray-300 flex items-center justify-center">
                                <span class="text-sm font-medium text-gray-700">A</span>
                            </div>
                            <span class="text-sm font-medium text-gray-700">{{ user?.name || 'Guest' }}</span>
                        </div>
                    </div>
                </div>
            </header>

            <div v-if="flash.success || flash.error" class="px-8 pt-6">
                <div
                    v-if="flash.success"
                    class="rounded-md border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-800"
                >
                    {{ flash.success }}
                </div>

                <div
                    v-if="flash.error"
                    class="mt-3 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-800"
                >
                    {{ flash.error }}
                </div>
            </div>

            <!-- Dashboard Content Slot -->
            <slot />
        </div>
    </div>
</template>


<script setup>
import { Link } from '@inertiajs/vue3'
import { usePage } from '@inertiajs/vue3'
import { computed } from 'vue'

const page = usePage()
const user = computed(() => page.props.auth.user)
const flash = computed(() => page.props.flash ?? {})

const navLinkClass = (pattern) =>
    route().current(pattern)
        ? 'flex items-center rounded-md bg-gray-100 px-4 py-2.5 text-sm font-medium text-gray-900'
        : 'flex items-center rounded-md px-4 py-2.5 text-sm font-medium text-gray-600 transition hover:bg-gray-50 hover:text-gray-900'
</script>
