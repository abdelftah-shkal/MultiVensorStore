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
                <NavigatorComp :navLinks="navLinks" />
            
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
            <HeaderComp :user="user" :url="page.url" :filters="page.props.filters ?? {}" />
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
import NavigatorComp from '@/Components/NavigatorComp.vue'
import HeaderComp from '@/Components/HeaderComp.vue'

const page = usePage()
const user = computed(() => page.props.auth.user)
const flash = computed(() => page.props.flash ?? {})

const navLinks = [
    {
        href: 'dashboard.admins.index',
        name: 'Dashboard',
        pattern: 'dashboard.admins.*',
        SvgIconPath: 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6'
    },
    {
        href: 'dashboard.categories.index',
        name: 'Categories',
        pattern: 'dashboard.categories.*',
        SvgIconPath: 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4'
    },
    {
        href: 'dashboard.products.index',
        name: 'Products',
        pattern: 'dashboard.products.*',
        SvgIconPath: 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4'
    }



]
const navLinkClass = (pattern) =>
    route().current(pattern)
        ? 'flex items-center rounded-md bg-gray-100 px-4 py-2.5 text-sm font-medium text-gray-900'
        : 'flex items-center rounded-md px-4 py-2.5 text-sm font-medium text-gray-600 transition hover:bg-gray-50 hover:text-gray-900'
</script>
