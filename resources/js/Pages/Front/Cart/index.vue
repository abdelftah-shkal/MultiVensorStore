<script setup>
import { computed } from 'vue'
import { Head, Link, useForm, usePage } from '@inertiajs/vue3'
import StoreLayout from '@/Layouts/StoreLayout.vue'
import StoreButton from '@/Components/store/StoreButton.vue'
import StoreSection from '@/Components/store/StoreSection.vue'
import { formatCurrency } from '@/lib/intl'

const page = usePage()

const props = defineProps({
    cart: {
        type: Array,
        default: () => [],
    },
    total: {
        type: [Number, String, null],
        default: 0,
    },
})

const quantityForm = useForm({
    quantity: 1,
})

const cartCount = computed(() => props.cart.reduce((sum, item) => sum + Number(item.quantity ?? 0), 0))
const normalizedTotal = computed(() => {
    const totalValue = Number(props.total ?? 0)
    return Number.isFinite(totalValue) ? formatCurrency(totalValue, page) : formatCurrency(0, page)
})

const lineTotal = (item) => {
    const price = Number(String(item.product?.price ?? 0).replace(/[^0-9.]/g, ''))
    return formatCurrency(price * Number(item.quantity ?? 0), page)
}

const updateQuantity = (item, nextQuantity) => {
    if (nextQuantity < 1 || quantityForm.processing) {
        return
    }

    quantityForm.quantity = nextQuantity
    quantityForm.patch(route('cart.update', item.id), {
        preserveScroll: true,
    })
}

const removeItem = (itemId) => {
    quantityForm.delete(route('cart.destroy', itemId), {
        preserveScroll: true,
    })
}
</script>

<template>
    <Head title="Cart" />

    <StoreLayout>
        <StoreSection
            eyebrow="Cart"
            title="A cleaner cart page in the new storefront system"
            description="The cart now follows the same rounded, elevated, Vue 3 standard as the homepage and product views."
        >
            <div class="grid gap-8 lg:grid-cols-[1.15fr_0.85fr]">
                <div class="space-y-4">
                    <article v-for="item in cart" :key="item.id" class="store-surface flex flex-col gap-5 p-5 sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex items-center gap-4">
                            <img
                                :src="item.product?.image_url"
                                :alt="item.product?.name"
                                width="96"
                                height="96"
                                loading="lazy"
                                class="h-24 w-24 rounded-[22px] object-cover"
                            >

                            <div class="space-y-2">
                                <Link :href="route('products.show', item.product?.slug)" class="text-lg font-bold text-[#dee4e1]">
                                    {{ item.product?.name }}
                                </Link>
                                <p class="text-sm text-[#879391]">{{ item.product?.price }}</p>
                                <button
                                    type="button"
                                    class="text-sm font-semibold text-[#ffb4ab]"
                                    :disabled="quantityForm.processing"
                                    @click="removeItem(item.id)"
                                >
                                    Remove
                                </button>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center gap-4 sm:justify-end">
                            <div class="inline-flex items-center rounded-full border border-white/10 bg-black/10 p-1">
                                <button
                                    type="button"
                                    class="flex h-10 w-10 items-center justify-center rounded-full text-lg font-semibold text-[#dee4e1]"
                                    :disabled="quantityForm.processing"
                                    @click="updateQuantity(item, item.quantity - 1)"
                                >
                                    -
                                </button>
                                <span class="min-w-10 text-center text-sm font-semibold text-[#dee4e1]">
                                    {{ item.quantity }}
                                </span>
                                <button
                                    type="button"
                                    class="flex h-10 w-10 items-center justify-center rounded-full text-lg font-semibold text-[#dee4e1]"
                                    :disabled="quantityForm.processing"
                                    @click="updateQuantity(item, item.quantity + 1)"
                                >
                                    +
                                </button>
                            </div>

                            <div class="min-w-[110px] text-right">
                                <p class="text-xs font-semibold uppercase tracking-[0.22em] text-[#879391]">Line total</p>
                                <p class="mt-1 text-lg font-bold text-[#dee4e1]">{{ lineTotal(item) }}</p>
                            </div>
                        </div>
                    </article>

                    <div v-if="!cart.length" class="store-surface p-10 text-center">
                        <h3 class="text-2xl font-bold text-[#dee4e1]">Your cart is empty</h3>
                        <p class="mt-3 text-sm leading-7 text-[#879391]">
                            Add products from the storefront and they will appear here with the same shared UI style.
                        </p>
                        <div class="mt-6">
                            <StoreButton href="/">Continue shopping</StoreButton>
                        </div>
                    </div>
                </div>

                <aside class="store-surface h-fit p-7">
                    <span class="store-eyebrow">Summary</span>
                    <h3 class="mt-4 text-2xl font-bold text-[#dee4e1]">Cart overview</h3>

                    <div class="mt-6 space-y-4">
                        <div class="flex items-center justify-between rounded-[22px] bg-black/10 px-4 py-4">
                            <span class="text-sm font-medium text-[#879391]">Items</span>
                            <span class="text-base font-bold text-[#dee4e1]">{{ cartCount }}</span>
                        </div>
                        <div class="flex items-center justify-between rounded-[22px] bg-black/10 px-4 py-4">
                            <span class="text-sm font-medium text-[#879391]">Total</span>
                            <span class="text-xl font-bold text-[#dee4e1]">{{ normalizedTotal }}</span>
                        </div>
                    </div>

                    <div class="mt-6">
                        <StoreButton href="/" variant="ghost" block>
                            Continue shopping
                        </StoreButton>
                    </div>
                </aside>
            </div>
        </StoreSection>
    </StoreLayout>
</template>
