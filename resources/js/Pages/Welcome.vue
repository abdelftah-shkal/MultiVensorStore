<script setup>
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    canLogin: {
        type: Boolean,
    },
    canRegister: {
        type: Boolean,
    },
});

const highlights = [
    {
        title: 'Manage Vendors',
        description: 'Review sellers, organize stores, and keep marketplace activity under control.',
    },
    {
        title: 'Track Categories',
        description: 'Build a clear category structure so products stay organized and easy to manage.',
    },
    {
        title: 'Monitor Operations',
        description: 'Use one admin area for marketplace oversight, approvals, and daily workflow.',
    },
];
</script>

<template>
    <Head title="Multi Vendor App" />

    <div class="min-h-screen bg-gray-50">
        <header class="border-b border-gray-200 bg-white">
            <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4 lg:px-8">
                <div class="flex items-center gap-4">
                    <div class="flex h-12 w-12 items-center justify-center rounded-lg bg-gray-100">
                        <ApplicationLogo class="h-7 w-7 fill-current text-gray-800" />
                    </div>

                    <div>
                        <p class="text-lg font-semibold text-gray-900">Multi Vendor App</p>
                        <p class="text-sm text-gray-500">Marketplace administration</p>
                    </div>
                </div>

                <nav v-if="canLogin" class="flex items-center gap-3">
                    <Link
                        v-if="$page.props.auth.user"
                        :href="route('dashboard.admins.index')"
                        class="rounded-md bg-gray-900 px-4 py-2 text-sm font-medium text-white transition hover:bg-gray-800"
                    >
                        Open Dashboard
                    </Link>

                    <template v-else>
                        <Link
                            :href="route('login')"
                            class="rounded-md border border-gray-300 px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-50"
                        >
                            Log in
                        </Link>

                        <Link
                            v-if="canRegister"
                            :href="route('register')"
                            class="rounded-md bg-gray-900 px-4 py-2 text-sm font-medium text-white transition hover:bg-gray-800"
                        >
                            Register
                        </Link>
                    </template>
                </nav>
            </div>
        </header>

        <main class="mx-auto max-w-7xl px-6 py-10 lg:px-8 lg:py-14">
            <section class="grid gap-8 lg:grid-cols-[1.2fr_0.8fr]">
                <div class="rounded-2xl border border-gray-200 bg-white p-8 shadow-sm lg:p-10">
                    <span class="inline-flex rounded-full bg-gray-100 px-3 py-1 text-xs font-semibold uppercase tracking-[0.2em] text-gray-600">
                        Custom Welcome
                    </span>

                    <h1 class="mt-6 max-w-3xl text-4xl font-semibold tracking-tight text-gray-900 lg:text-5xl">
                        Run your multi-vendor marketplace from one clean admin workspace.
                    </h1>

                    <p class="mt-5 max-w-2xl text-base leading-8 text-gray-600">
                        This project is built for managing vendors, product categories, and marketplace
                        operations in one place. The welcome page now reflects the app itself instead of
                        showing default Laravel starter content.
                    </p>

                    <div v-if="canLogin" class="mt-8 flex flex-wrap gap-3">
                        <Link
                            v-if="$page.props.auth.user"
                            :href="route('dashboard.admins.index')"
                            class="rounded-md bg-gray-900 px-5 py-3 text-sm font-medium text-white transition hover:bg-gray-800"
                        >
                            Go to Admin Dashboard
                        </Link>

                        <template v-else>
                            <Link
                                :href="route('login')"
                                class="rounded-md bg-gray-900 px-5 py-3 text-sm font-medium text-white transition hover:bg-gray-800"
                            >
                                Log in
                            </Link>

                            <Link
                                v-if="canRegister"
                                :href="route('register')"
                                class="rounded-md border border-gray-300 px-5 py-3 text-sm font-medium text-gray-700 transition hover:bg-gray-50"
                            >
                                Create account
                            </Link>
                        </template>
                    </div>
                </div>

                <div class="rounded-2xl border border-gray-200 bg-white p-8 shadow-sm lg:p-10">
                    <h2 class="text-xl font-semibold text-gray-900">What this system is for</h2>

                    <div class="mt-6 space-y-4">
                        <div
                            v-for="highlight in highlights"
                            :key="highlight.title"
                            class="rounded-xl border border-gray-200 bg-gray-50 p-4"
                        >
                            <h3 class="text-sm font-semibold text-gray-900">{{ highlight.title }}</h3>
                            <p class="mt-2 text-sm leading-6 text-gray-600">
                                {{ highlight.description }}
                            </p>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </div>
</template>
