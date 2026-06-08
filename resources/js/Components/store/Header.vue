<script setup>
import { computed } from 'vue'
import { Link, usePage } from '@inertiajs/vue3'
import CartDropdown from './CartDropdown.vue'
import NotificationIcon from '@/Components/NotificationIcon.vue'

const page = usePage()

const cartItems = computed(() => page.props.cart?.items ?? [])
const cartCount = computed(() => page.props.cart?.count ?? 0)
const isAuthenticated = computed(() => Boolean(page.props.auth?.user))
const userName = computed(() => page.props.auth?.user?.name ?? 'Account')
</script>

<template>
    <header class="sticky top-0 z-40 border-b border-white/8 bg-[#0f1413]/84 backdrop-blur-xl">
        <div class="store-container py-4">
            <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                <div class="flex items-center justify-between gap-4">
                    <Link href="/" class="flex items-center gap-3">
                        <div
                            class="flex h-12 w-12 items-center justify-center rounded-2xl text-lg font-bold text-[#003732]"
                            style="background: linear-gradient(135deg, var(--store-primary), var(--store-secondary));"
                        >
                            M
                        </div>
                        <div>
                            <p class="text-lg font-bold text-[#dee4e1]">Lumina Commerce</p>
                            <p class="text-sm text-[#879391]">Premium multi-vendor marketplace</p>
                        </div>
                    </Link>

                    <Link
                        :href="route('cart.index')"
                        class="relative inline-flex items-center justify-center rounded-full border border-white/10 bg-white/5 px-4 py-2 text-sm font-semibold text-[#dee4e1] shadow-sm lg:hidden"
                    >
                        Cart
                        <span class="ml-2 inline-flex min-w-6 items-center justify-center rounded-full bg-[#ffb95f]/15 px-2 py-1 text-xs font-bold text-[#ffddb8]">
                            {{ cartCount }}
                        </span>
                    </Link>
                </div>

                <nav class="flex flex-wrap items-center gap-3 text-sm font-medium text-[#bcc9c6]">
                    <Link href="/" class="rounded-full px-4 py-2 hover:bg-white/5 hover:text-[#dee4e1]">
                        Home
                    </Link>
                    <Link :href="route('products.index')" class="rounded-full px-4 py-2 hover:bg-white/5 hover:text-[#dee4e1]">
                        Products
                    </Link>
                    <Link :href="route('cart.index')" class="rounded-full px-4 py-2 hover:bg-white/5 hover:text-[#dee4e1]">
                        Cart
                    </Link>
                </nav>

                <div class="hidden items-center gap-3 lg:flex">
                    <NotificationIcon />
                    <CartDropdown :items="cartItems" :cart-count="cartCount" />

                    <template v-if="isAuthenticated">
                        <Link
                            href="/profile"
                            class="inline-flex items-center gap-2 rounded-full bg-white/5 px-4 py-2 text-sm font-semibold text-[#dee4e1] ring-1 ring-white/10"
                        >
                            {{ userName }}
                        </Link>
                    </template>
                    <template v-else>
                        <Link href="/login" class="store-btn store-btn-ghost">Sign In</Link>
                        <Link href="/register" class="store-btn store-btn-primary">Create Account</Link>
                    </template>
                </div>
            </div>


        </div>
    </header>
</template>
