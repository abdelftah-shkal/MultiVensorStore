<script setup>
import { computed } from "vue";
import { Head, Link, useForm } from "@inertiajs/vue3";
import StoreLayout from "@/Layouts/StoreLayout.vue";
import StoreButton from "@/Components/store/StoreButton.vue";
import StoreSection from "@/Components/store/StoreSection.vue";

const props = defineProps({
    items: {
        type: Array,
        default: () => [],
    },
    total: {
        type: [Number, String],
        default: 0,
    },
    countries: {
        type: Object,
        default: () => ({}),
    },
});

const form = useForm({
    first_name: "",
    last_name: "",
    email: "",
    phone: "",
    shipping_address: "",
    shipping_city: "",
    shipping_post_code: "",
    shipping_country: "",
    shipping_region_state: "",
    billing_full_name: "",
    billing_address: "",
    billing_city: "",
    billing_post_code: "",
    billing_country: "",
    billing_region_state: "",
    same_delivery_address: true,
    payment_method: "cash_on_delivery",
});

const countryOptions = computed(() =>
    Object.entries(props.countries ?? {}).map(([code, name]) => ({
        code,
        name,
    })),
);

const currencyFormatter = new Intl.NumberFormat("en-US", {
    style: "currency",
    currency: "USD",
});

const numericTotal = computed(() => {
    const value = Number(props.total ?? 0);
    return Number.isFinite(value) ? value : 0;
});

const itemCount = computed(() =>
    props.items.reduce((sum, item) => sum + Number(item.quantity ?? 0), 0),
);

const formattedTotal = computed(() =>
    currencyFormatter.format(numericTotal.value),
);

const subtotalLabel = computed(
    () => `${itemCount.value} item${itemCount.value === 1 ? "" : "s"}`,
);

const lineTotal = (item) => {
    const price = Number(item.product?.price ?? 0);
    const quantity = Number(item.quantity ?? 0);
    return currencyFormatter.format(price * quantity);
};

const itemUnitPrice = (item) => {
    const price = Number(item.product?.price ?? 0);
    return currencyFormatter.format(price);
};

const submit = () => {
    form.transform((data) => {
        const billingFirst = data.billing_full_name ? data.billing_full_name.split(" ")[0] : data.first_name;
        const billingLast = data.billing_full_name ? data.billing_full_name.split(" ").slice(1).join(" ") : data.last_name;
        
        return {
            payment_method: data.payment_method === "cash_on_delivery" ? "cash" : "card",
            addr: {
                shipping: {
                    first_name: data.first_name,
                    last_name: data.last_name,
                    email: data.email,
                    phone: data.phone,
                    address: data.shipping_address,
                    city: data.shipping_city,
                    postal_code: data.shipping_post_code,
                    country: data.shipping_country,
                    state: data.shipping_region_state,
                },
                billing: data.same_delivery_address ? {
                    first_name: data.first_name,
                    last_name: data.last_name,
                    email: data.email,
                    phone: data.phone,
                    address: data.shipping_address,
                    city: data.shipping_city,
                    postal_code: data.shipping_post_code,
                    country: data.shipping_country,
                    state: data.shipping_region_state,
                } : {
                    first_name: billingFirst,
                    last_name: billingLast,
                    email: data.email,
                    phone: data.phone,
                    address: data.billing_address,
                    city: data.billing_city,
                    postal_code: data.billing_post_code,
                    country: data.billing_country,
                    state: data.billing_region_state,
                }
            }
        };
    }).post(route("checkout.store"));
};
</script>

<template>
    <Head title="Checkout" />

    <StoreLayout>
        <StoreSection
            eyebrow="Checkout"
            title="Secure your order"
            description="A premium two-column checkout flow inspired by your reference, rebuilt in Vue and aligned with the Lumina dark storefront theme."
        >
            <div class="grid gap-8 xl:grid-cols-[1.1fr_0.9fr]">
                <div class="space-y-8">
                    <section class="store-surface overflow-hidden">
                        <div class="border-b border-white/8 px-6 py-5 sm:px-8">
                            <div class="flex items-center gap-3">
                                <span class="store-eyebrow">Step 1</span>
                                <h3
                                    class="text-2xl font-semibold text-[#dee4e1]"
                                >
                                    Payment method
                                </h3>
                            </div>
                            <p
                                class="mt-3 max-w-2xl text-sm leading-7 text-[#879391]"
                            >
                                Choose how the order should be processed before
                                you complete the checkout details.
                            </p>
                        </div>

                        <div
                            class="grid gap-4 px-6 py-6 sm:grid-cols-2 sm:px-8"
                        >
                            <label
                                class="store-surface-strong cursor-pointer p-5"
                            >
                                <div class="flex items-start gap-4">
                                    <input
                                        v-model="form.payment_method"
                                        type="radio"
                                        value="cash_on_delivery"
                                        class="mt-1 text-[#6bd8cb] focus:ring-[#6bd8cb]"
                                    />
                                    <div class="min-w-0">
                                        <p
                                            class="text-base font-semibold text-[#dee4e1]"
                                        >
                                            Cash on delivery
                                        </p>
                                        <p
                                            class="mt-1 text-sm leading-6 text-[#879391]"
                                        >
                                            Confirm the order now and collect
                                            payment when the shipment arrives.
                                        </p>
                                    </div>
                                </div>
                            </label>

                            <label
                                class="store-surface-strong cursor-pointer p-5"
                            >
                                <div class="flex items-start gap-4">
                                    <input
                                        v-model="form.payment_method"
                                        type="radio"
                                        value="card"
                                        class="mt-1 text-[#6bd8cb] focus:ring-[#6bd8cb]"
                                    />
                                    <div class="min-w-0">
                                        <p
                                            class="text-base font-semibold text-[#dee4e1]"
                                        >
                                            Card payment
                                        </p>
                                        <p
                                            class="mt-1 text-sm leading-6 text-[#879391]"
                                        >
                                            Keep this selected if your backend
                                            flow will later capture online
                                            payment.
                                        </p>
                                    </div>
                                </div>
                            </label>
                        </div>
                    </section>

                    <section class="store-surface overflow-hidden">
                        <div class="border-b border-white/8 px-6 py-5 sm:px-8">
                            <div class="flex items-center gap-3">
                                <span class="store-eyebrow">Step 2</span>
                                <h3
                                    class="text-2xl font-semibold text-[#dee4e1]"
                                >
                                    Shipping address
                                </h3>
                            </div>
                            <p
                                class="mt-3 max-w-2xl text-sm leading-7 text-[#879391]"
                            >
                                The form layout follows the structure in your
                                reference while keeping the existing store look
                                and spacing.
                            </p>
                        </div>

                        <form
                            class="space-y-8 px-6 py-6 sm:px-8 sm:py-8"
                            @submit.prevent="submit"
                        >
                            <div class="grid gap-6 md:grid-cols-2">
                                <div>
                                    <label for="first_name" class="store-label"
                                        >First Name</label
                                    >
                                    <input
                                        id="first_name"
                                        v-model="form.first_name"
                                        type="text"
                                        class="dashboard-input min-h-[48px]"
                                        autocomplete="given-name"
                                    />
                                    <p
                                        v-if="form.errors.first_name"
                                        class="mt-2 text-sm text-[#ffb4ab]"
                                    >
                                        {{ form.errors.first_name }}
                                    </p>
                                </div>

                                <div>
                                    <label for="last_name" class="store-label"
                                        >Last Name</label
                                    >
                                    <input
                                        id="last_name"
                                        v-model="form.last_name"
                                        type="text"
                                        class="dashboard-input min-h-[48px]"
                                        autocomplete="family-name"
                                    />
                                    <p
                                        v-if="form.errors.last_name"
                                        class="mt-2 text-sm text-[#ffb4ab]"
                                    >
                                        {{ form.errors.last_name }}
                                    </p>
                                </div>

                                <div>
                                    <label for="email" class="store-label"
                                        >Email Address</label
                                    >
                                    <input
                                        id="email"
                                        v-model="form.email"
                                        type="email"
                                        class="dashboard-input min-h-[48px]"
                                        autocomplete="email"
                                    />
                                    <p
                                        v-if="form.errors.email"
                                        class="mt-2 text-sm text-[#ffb4ab]"
                                    >
                                        {{ form.errors.email }}
                                    </p>
                                </div>

                                <div>
                                    <label for="phone" class="store-label"
                                        >Phone Number</label
                                    >
                                    <input
                                        id="phone"
                                        v-model="form.phone"
                                        type="tel"
                                        class="dashboard-input min-h-[48px]"
                                        autocomplete="tel"
                                    />
                                    <p
                                        v-if="form.errors.phone"
                                        class="mt-2 text-sm text-[#ffb4ab]"
                                    >
                                        {{ form.errors.phone }}
                                    </p>
                                </div>

                                <div class="md:col-span-2">
                                    <label
                                        for="shipping_address"
                                        class="store-label"
                                        >Street Address</label
                                    >
                                    <input
                                        id="shipping_address"
                                        v-model="form.shipping_address"
                                        type="text"
                                        class="dashboard-input min-h-[48px]"
                                        autocomplete="street-address"
                                    />
                                    <p
                                        v-if="form.errors.shipping_address"
                                        class="mt-2 text-sm text-[#ffb4ab]"
                                    >
                                        {{ form.errors.shipping_address }}
                                    </p>
                                </div>

                                <div>
                                    <label
                                        for="shipping_city"
                                        class="store-label"
                                        >City</label
                                    >
                                    <input
                                        id="shipping_city"
                                        v-model="form.shipping_city"
                                        type="text"
                                        class="dashboard-input min-h-[48px]"
                                        autocomplete="address-level2"
                                    />
                                    <p
                                        v-if="form.errors.shipping_city"
                                        class="mt-2 text-sm text-[#ffb4ab]"
                                    >
                                        {{ form.errors.shipping_city }}
                                    </p>
                                </div>

                                <div>
                                    <label
                                        for="shipping_post_code"
                                        class="store-label"
                                        >Post Code</label
                                    >
                                    <input
                                        id="shipping_post_code"
                                        v-model="form.shipping_post_code"
                                        type="text"
                                        class="dashboard-input min-h-[48px]"
                                        autocomplete="postal-code"
                                    />
                                    <p
                                        v-if="form.errors.shipping_post_code"
                                        class="mt-2 text-sm text-[#ffb4ab]"
                                    >
                                        {{ form.errors.shipping_post_code }}
                                    </p>
                                </div>

                                <div>
                                    <label
                                        for="shipping_country"
                                        class="store-label"
                                        >Country</label
                                    >
                                    <select
                                        id="shipping_country"
                                        v-model="form.shipping_country"
                                        class="dashboard-input min-h-[48px]"
                                        autocomplete="country-name"
                                    >
                                        <option value="">Select country</option>
                                        <option
                                            v-for="country in countryOptions"
                                            :key="country.code"
                                            :value="country.code"
                                        >
                                            {{ country.name }}
                                        </option>
                                    </select>
                                    <p
                                        v-if="form.errors.shipping_country"
                                        class="mt-2 text-sm text-[#ffb4ab]"
                                    >
                                        {{ form.errors.shipping_country }}
                                    </p>
                                </div>

                                <div>
                                    <label
                                        for="shipping_region_state"
                                        class="store-label"
                                        >Region / State</label
                                    >
                                    <input
                                        id="shipping_region_state"
                                        v-model="form.shipping_region_state"
                                        type="text"
                                        class="dashboard-input min-h-[48px]"
                                        autocomplete="address-level1"
                                    />
                                    <p
                                        v-if="form.errors.shipping_region_state"
                                        class="mt-2 text-sm text-[#ffb4ab]"
                                    >
                                        {{ form.errors.shipping_region_state }}
                                    </p>
                                </div>
                            </div>

                            <div class="store-divider pt-6">
                                <label
                                    class="flex items-start gap-3 text-sm leading-6 text-[#bcc9c6]"
                                >
                                    <input
                                        v-model="form.same_delivery_address"
                                        type="checkbox"
                                        class="mt-1 h-5 w-5 rounded border border-white/15 bg-black/10 text-[#6bd8cb] focus:ring-[#6bd8cb]"
                                    />
                                    <span
                                        >Billing address is the same as
                                        shipping.</span
                                    >
                                </label>
                            </div>

                            <section
                                v-if="!form.same_delivery_address"
                                class="store-divider pt-6"
                            >
                                <div class="mb-6 flex items-center gap-3">
                                    <span class="store-eyebrow">Optional</span>
                                    <h4
                                        class="text-xl font-semibold text-[#dee4e1]"
                                    >
                                        Billing address
                                    </h4>
                                </div>

                                <div class="grid gap-6 md:grid-cols-2">
                                    <div class="md:col-span-2">
                                        <label
                                            for="billing_full_name"
                                            class="store-label"
                                            >Full Name</label
                                        >
                                        <input
                                            id="billing_full_name"
                                            v-model="form.billing_full_name"
                                            type="text"
                                            class="dashboard-input min-h-[48px]"
                                        />
                                    </div>

                                    <div class="md:col-span-2">
                                        <label
                                            for="billing_address"
                                            class="store-label"
                                            >Street Address</label
                                        >
                                        <input
                                            id="billing_address"
                                            v-model="form.billing_address"
                                            type="text"
                                            class="dashboard-input min-h-[48px]"
                                        />
                                    </div>

                                    <div>
                                        <label
                                            for="billing_city"
                                            class="store-label"
                                            >City</label
                                        >
                                        <input
                                            id="billing_city"
                                            v-model="form.billing_city"
                                            type="text"
                                            class="dashboard-input min-h-[48px]"
                                        />
                                    </div>

                                    <div>
                                        <label
                                            for="billing_post_code"
                                            class="store-label"
                                            >Post Code</label
                                        >
                                        <input
                                            id="billing_post_code"
                                            v-model="form.billing_post_code"
                                            type="text"
                                            class="dashboard-input min-h-[48px]"
                                        />
                                    </div>

                                    <div>
                                        <label
                                            for="billing_country"
                                            class="store-label"
                                            >Country</label
                                        >
                                        <select
                                            id="billing_country"
                                            v-model="form.billing_country"
                                            class="dashboard-input min-h-[48px]"
                                        >
                                            <option value="">
                                                Select country
                                            </option>
                                            <option
                                                v-for="country in countryOptions"
                                                :key="`billing-${country.code}`"
                                                :value="country.code"
                                            >
                                                {{ country.name }}
                                            </option>
                                        </select>
                                    </div>

                                    <div>
                                        <label
                                            for="billing_region_state"
                                            class="store-label"
                                            >Region / State</label
                                        >
                                        <input
                                            id="billing_region_state"
                                            v-model="form.billing_region_state"
                                            type="text"
                                            class="dashboard-input min-h-[48px]"
                                        />
                                    </div>
                                </div>
                            </section>

                            <div
                                class="rounded-[20px] border border-[#6bd8cb]/15 bg-[#6bd8cb]/8 p-4 text-sm leading-7 text-[#bcc9c6]"
                            >
                                Your checkout data stays in the same premium
                                dark theme as the storefront while following the
                                clearer section structure from the reference
                                interface.
                            </div>

                            <div class="flex flex-wrap gap-3">
                                <StoreButton
                                    type="submit"
                                    :disabled="form.processing"
                                    @click="submit"
                                >
                                    {{
                                        form.processing
                                            ? "Submitting..."
                                            : "Complete purchase"
                                    }}
                                </StoreButton>
                                <StoreButton
                                    :href="route('cart.index')"
                                    variant="ghost"
                                >
                                    Back to cart
                                </StoreButton>
                            </div>
                        </form>
                    </section>
                </div>

                <aside class="space-y-6 xl:sticky xl:top-28">
                    <section class="store-surface overflow-hidden">
                        <div class="border-b border-white/8 px-6 py-5">
                            <div
                                class="flex items-center justify-between gap-4"
                            >
                                <div>
                                    <h3
                                        class="text-2xl font-semibold text-[#dee4e1]"
                                    >
                                        Order summary
                                    </h3>
                                    <p
                                        class="mt-2 text-sm leading-7 text-[#879391]"
                                    >
                                        Real items currently stored in the cart.
                                    </p>
                                </div>
                                <span class="store-badge">{{
                                    subtotalLabel
                                }}</span>
                            </div>
                        </div>

                        <div
                            v-if="items.length"
                            class="max-h-[360px] space-y-5 overflow-y-auto px-6 py-6"
                        >
                            <article
                                v-for="item in items"
                                :key="item.id"
                                class="group flex gap-4"
                            >
                                <div
                                    class="relative h-20 w-20 overflow-hidden rounded-[20px] bg-black/10"
                                >
                                    <img
                                        :src="item.product?.image_url"
                                        :alt="item.product?.name"
                                        class="h-full w-full object-cover transition duration-300 group-hover:scale-105"
                                    />
                                    <span
                                        class="absolute right-2 top-2 inline-flex min-w-6 items-center justify-center rounded-full bg-[#6bd8cb] px-1.5 py-0.5 text-[11px] font-bold text-[#003732]"
                                    >
                                        {{ item.quantity }}
                                    </span>
                                </div>

                                <div class="min-w-0 flex-1">
                                    <p
                                        class="truncate text-base font-semibold text-[#dee4e1]"
                                    >
                                        {{ item.product?.name }}
                                    </p>
                                    <p class="mt-1 text-sm text-[#879391]">
                                        {{ item.quantity }} x
                                        {{ itemUnitPrice(item) }}
                                    </p>
                                    <p
                                        class="mt-2 text-lg font-bold text-[#6bd8cb]"
                                    >
                                        {{ lineTotal(item) }}
                                    </p>
                                </div>
                            </article>
                        </div>

                        <div v-else class="px-6 py-10 text-sm text-[#879391]">
                            Your cart is empty.
                        </div>

                        <div class="store-divider px-6 py-6">
                            <div class="space-y-3">
                                <div
                                    class="flex items-center justify-between text-sm text-[#bcc9c6]"
                                >
                                    <span>Subtotal</span>
                                    <span
                                        class="font-semibold text-[#dee4e1]"
                                        >{{ formattedTotal }}</span
                                    >
                                </div>
                                <div
                                    class="flex items-center justify-between text-sm text-[#bcc9c6]"
                                >
                                    <span>Shipping</span>
                                    <span class="dashboard-chip"
                                        >Calculated later</span
                                    >
                                </div>
                                <div
                                    class="flex items-center justify-between text-sm text-[#bcc9c6]"
                                >
                                    <span>Taxes</span>
                                    <span class="text-[#879391]"
                                        >Included at confirmation</span
                                    >
                                </div>
                            </div>

                            <div class="mt-5 border-t border-[#6bd8cb]/12 pt-5">
                                <div
                                    class="flex items-end justify-between gap-4"
                                >
                                    <span
                                        class="text-xl font-semibold text-[#dee4e1]"
                                        >Total</span
                                    >
                                    <span
                                        class="text-4xl font-bold tracking-tight text-[#6bd8cb]"
                                        >{{ formattedTotal }}</span
                                    >
                                </div>
                            </div>

                            <div class="mt-6">
                                <StoreButton
                                    type="submit"
                                    block
                                    :disabled="form.processing"
                                    @click="submit"
                                >
                                    {{
                                        form.processing
                                            ? "Submitting..."
                                            : "Complete Purchase"
                                    }}
                                </StoreButton>
                            </div>
                        </div>
                    </section>
                </aside>
            </div>
        </StoreSection>
    </StoreLayout>
</template>
