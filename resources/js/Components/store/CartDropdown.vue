<script setup>
import { ref, onMounted, onUnmounted, computed } from 'vue';
import { Link, router } from '@inertiajs/vue3';

const props = defineProps({
    items: {
        type: Array,
        default: () => []
    },
    cartCount: {
        type: Number,
        default: 0
    }
});

const isOpen = ref(false);
const dropdownRef = ref(null);

const cartTotal = computed(() => {
    return props.items.reduce((total, item) => {
        const price = parseFloat(item.product?.price || 0);
        return total + (price * item.quantity);
    }, 0).toFixed(2);
});

const removeItem = (itemId) => {
    router.delete(route('cart.destroy', itemId), {
        preserveScroll: true,
        onSuccess: () => {
            if (props.items.length <= 1) {
                isOpen.value = false;
            }
        },
    });
};

const toggleDropdown = () => {
    isOpen.value = !isOpen.value;
};

const closeDropdown = (e) => {
    if (dropdownRef.value && !dropdownRef.value.contains(e.target)) {
        isOpen.value = false;
    }
};

onMounted(() => {
    document.addEventListener('click', closeDropdown);
});

onUnmounted(() => {
    document.removeEventListener('click', closeDropdown);
});
</script>

<template>
    <div class="relative" ref="dropdownRef">
        <!-- Cart Toggle Button (Matches the original button style but acts as dropdown trigger) -->
        <button 
            @click="toggleDropdown"
            class="inline-flex items-center gap-3 rounded-full border border-white/10 bg-white/5 px-4 py-2 text-sm font-semibold text-[#dee4e1] shadow-sm transition-colors hover:bg-white/10 focus:outline-none focus:ring-2 focus:ring-[#6bd8cb]/50"
            :aria-expanded="isOpen"
        >
            <span>Cart</span>
            <span class="store-badge">{{ cartCount }} item<span v-if="cartCount !== 1">s</span></span>
        </button>

        <!-- Dropdown Menu Panel -->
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
                class="absolute right-0 mt-3 w-80 md:w-[26rem] rounded-2xl border border-white/10 bg-[#0f1413]/95 p-4 backdrop-blur-xl shadow-2xl z-50 origin-top-right flex flex-col"
            >
                <!-- Dropdown Header -->
                <div class="mb-4">
                    <h3 class="text-base font-semibold text-[#dee4e1]">Current cart</h3>
                    <p class="text-sm text-[#879391]">Items currently stored in the active cart.</p>
                </div>
                
                <!-- Scrollable Item List -->
                <div class="flex flex-col gap-3 max-h-80 overflow-y-auto pr-2 custom-scrollbar">
                    <div 
                        v-for="item in items" 
                        :key="item.id"
                        class="flex items-center gap-4 rounded-xl border border-white/5 bg-white/5 p-3 transition-colors hover:bg-white/10"
                    >
                        <!-- Item Image -->
                        <div class="flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-lg overflow-hidden bg-black/10">
                            <img 
                                v-if="item.product?.image_url" 
                                :src="item.product?.image_url" 
                                :alt="item.product?.name" 
                                class="h-full w-full object-cover" 
                            />
                            <svg v-else class="h-6 w-6 text-[#879391]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                            </svg>
                        </div>
                        
                        <!-- Item Details -->
                        <div class="flex flex-1 flex-col">
                            <h4 class="text-sm font-semibold text-[#dee4e1] line-clamp-1">{{ item.product?.name }}</h4>
                            <p class="text-xs text-[#879391]">{{ item.quantity }} x {{ item.product?.price }}</p>
                        </div>

                        <!-- Remove Button -->
                        <button
                            @click.stop="removeItem(item.id)"
                            class="flex h-7 w-7 flex-shrink-0 items-center justify-center rounded-full text-[#5c6b68] transition-colors hover:bg-[#ffb4ab]/15 hover:text-[#ffb4ab]"
                            aria-label="Remove item"
                        >
                            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Dropdown Footer & Checkout -->
                <div class="mt-4 border-t border-white/10 pt-4" v-if="items.length > 0">
                    <div class="mb-4 flex items-center justify-between">
                        <span class="text-sm font-medium text-[#879391]">Total</span>
                        <span class="text-base font-bold text-[#dee4e1]">${{ cartTotal }}</span>
                    </div>
                    <!-- Go to Cart / Checkout Page -->
                    <Link 
                        :href="route('checkout')"
                        class="block w-full text-center rounded-xl bg-[#6bd8cb] py-2.5 text-sm font-semibold text-[#0f1413] transition-colors hover:bg-[#5bc2b6] focus:outline-none focus:ring-2 focus:ring-[#6bd8cb]/50 focus:ring-offset-2 focus:ring-offset-[#0f1413]"
                        @click="isOpen = false"
                    >
                        Checkout
                    </Link>
                </div>
                
                <!-- Empty State -->
                <div v-else class="py-6 text-center text-sm text-[#879391]">
                    Your cart is empty.
                </div>
            </div>
        </transition>
    </div>
</template>

<style scoped>
.store-badge {
    @apply flex items-center justify-center rounded-full bg-[#3d3122] px-2 py-0.5 text-xs font-semibold text-[#f1c376];
}

/* Custom Scrollbar */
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
