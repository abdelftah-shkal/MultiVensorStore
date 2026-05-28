<script setup>
import { computed } from 'vue'
import { Link, usePage } from '@inertiajs/vue3'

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
                    <Link
                        :href="route('cart.index')"
                        class="inline-flex items-center gap-3 rounded-full border border-white/10 bg-white/5 px-4 py-2 text-sm font-semibold text-[#dee4e1] shadow-sm"
                    >
                        <span>Cart</span>
                        <span class="store-badge">{{ cartCount }} item<span v-if="cartCount !== 1">s</span></span>
                    </Link>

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

            <div v-if="cartItems.length" class="mt-4 hidden lg:block">
                <div class="store-glass rounded-[24px] p-4">
                    <div class="flex flex-wrap items-center justify-between gap-4">
                        <div>
                            <p class="text-sm font-semibold text-[#dee4e1]">Current cart</p>
                            <p class="text-sm text-[#879391]">Items currently stored in the active cart.</p>
                        </div>

                        <div class="flex flex-1 flex-wrap gap-3 lg:justify-end">
                            <div
                                v-for="item in cartItems.slice(0, 3)"
                                :key="item.id"
                                class="flex min-w-[220px] items-center gap-3 rounded-2xl border border-white/8 bg-black/10 px-3 py-2"
                            >
                                <img
                                    :src="item.product?.image_url"
                                    :alt="item.product?.name"
                                    width="48"
                                    height="48"
                                    loading="lazy"
                                    class="h-12 w-12 rounded-xl object-cover"
                                >
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-semibold text-[#dee4e1]">
                                        {{ item.product?.name }}
                                    </p>
                                    <p class="text-xs text-[#879391]">
                                        {{ item.quantity }} x {{ item.product?.price }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </header>
</template>
