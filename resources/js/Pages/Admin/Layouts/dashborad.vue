<template>
    <div class="dashboard-shell min-h-screen">
        <aside class="dashboard-sidebar fixed inset-y-0 left-0 hidden w-72 xl:flex">
            <div class="flex h-full w-full flex-col">
                <div class="border-b border-white/8 px-6 py-6">
                    <p class="text-xs font-semibold uppercase tracking-[0.22em] text-[#879391]">Lumina Commerce</p>
                    <h1 class="mt-3 text-2xl font-bold text-[#dee4e1]">Admin Console</h1>
                    <p class="mt-2 text-sm leading-6 text-[#879391]">
                        Real catalog data, dark glass interface, and no placeholder metrics.
                    </p>
                </div>

                <NavigatorComp :navLinks="navLinks" />

                <div class="space-y-3 border-t border-white/8 px-4 py-4">
                    <Link
                        :href="route('home')"
                        class="dashboard-btn dashboard-btn-secondary w-full"
                    >
                        Open storefront
                    </Link>
                    <Link
                        :href="route('logout')"
                        method="post"
                        as="button"
                        class="dashboard-btn w-full border border-[#ffb4ab]/25 bg-[#ffb4ab]/10 text-[#ffb4ab]"
                    >
                        Logout
                    </Link>
                </div>
            </div>
        </aside>

        <div class="xl:pl-72">
            <HeaderComp :user="user" :url="page.url" :filters="page.props.filters ?? {}">
                <template #breadcrumb>
                    <slot name="breadcrumb" />
                </template>
            </HeaderComp>

            <div v-if="flash.success || flash.error" class="px-6 pt-6 xl:px-8">
                <div
                    v-if="flash.success"
                    class="store-surface rounded-2xl border border-[#6bd8cb]/20 px-4 py-3 text-sm font-medium text-[#89f5e7]"
                >
                    {{ flash.success }}
                </div>

                <div
                    v-if="flash.error"
                    class="store-surface mt-3 rounded-2xl border border-[#ffb4ab]/20 px-4 py-3 text-sm font-medium text-[#ffdad6]"
                >
                    {{ flash.error }}
                </div>
            </div>

            <slot />
        </div>
    </div>
</template>

<script setup>
import { Link, usePage } from '@inertiajs/vue3'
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
        SvgIconPath: 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6',
    },
    {
        href: 'dashboard.categories.index',
        name: 'Categories',
        pattern: 'dashboard.categories.*',
        SvgIconPath: 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4',
    },
    {
        href: 'dashboard.products.index',
        name: 'Products',
        pattern: 'dashboard.products.*',
        SvgIconPath: 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4',
    },
]
</script>
