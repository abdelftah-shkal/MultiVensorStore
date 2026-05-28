<script setup>
import { Link } from '@inertiajs/vue3'
</script>

<template>
    <footer class="pb-8 pt-16">
        <div class="store-container">
            <div class="store-hero overflow-hidden rounded-[36px] px-6 py-10 sm:px-10">
                <div class="grid gap-10 lg:grid-cols-[1.1fr_0.9fr]">
                    <div class="space-y-5">
                        <span class="store-eyebrow">Lumina Commerce</span>
                        <div>
                            <h2 class="text-3xl font-bold tracking-tight text-[#dee4e1] sm:text-4xl">
                                Built around real marketplace data and a single shared visual system.
                            </h2>
                            <p class="mt-4 max-w-2xl text-base leading-7 text-[#879391]">
                                The storefront and admin area now follow the same dark glass design language from your design document.
                            </p>
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="store-surface p-5">
                            <p class="text-xs font-semibold uppercase tracking-[0.22em] text-[#879391]">Navigate</p>
                            <div class="mt-4 flex flex-col gap-3 text-sm text-[#dee4e1]">
                                <Link href="/">Home</Link>
                                <Link :href="route('products.index')">Products</Link>
                                <Link :href="route('cart.index')">Cart</Link>
                            </div>
                        </div>

                        <div class="store-surface p-5">
                            <p class="text-xs font-semibold uppercase tracking-[0.22em] text-[#879391]">Account</p>
                            <div class="mt-4 flex flex-col gap-3 text-sm text-[#dee4e1]">
                                <Link href="/login">Sign In</Link>
                                <Link href="/register">Register</Link>
                                <Link href="/profile">Profile</Link>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </footer>
</template>
